USE BD_Spinova;

-- Pour pouvoir relancer le script : on supprime l'ancienne version
DROP TRIGGER IF EXISTS trg_commande_validee;
DROP TRIGGER IF EXISTS trg_reglement_points;
DROP TRIGGER IF EXISTS trg_avis_note;
DROP PROCEDURE IF EXISTS sp_payer_commande;
DROP PROCEDURE IF EXISTS sp_valider_commande;
DROP PROCEDURE IF EXISTS sp_valider_stock;
DROP FUNCTION IF EXISTS fn_impayes_client;
DROP FUNCTION IF EXISTS fn_total_commande;

DELIMITER $$

-- ---------------------------------------------------------------
-- 1. FONCTIONS
-- ---------------------------------------------------------------

-- Prix total d'une commande
CREATE FUNCTION fn_total_commande(p_num INT) RETURNS DECIMAL(10,2)
READS SQL DATA
BEGIN
    DECLARE v_total DECIMAL(10,2);

    SELECT COALESCE(SUM(qte * prixUnitaire), 0) INTO v_total
    FROM LigneCommande
    WHERE numeroCommande = p_num;

    RETURN v_total;
END$$

-- Somme que le client n'a pas encore payee.
-- On lit ses commandes une par une avec un curseur.
CREATE FUNCTION fn_impayes_client(p_user INT) RETURNS DECIMAL(10,2)
READS SQL DATA
BEGIN
    DECLARE v_fini    INT DEFAULT 0;
    DECLARE v_num     INT;
    DECLARE v_total   DECIMAL(10,2);
    DECLARE v_paye    DECIMAL(10,2);
    DECLARE v_impayes DECIMAL(10,2) DEFAULT 0;

    -- le curseur : la liste des commandes du client (sans les devis)
    DECLARE cur_commandes CURSOR FOR
        SELECT numeroCommande FROM Commande
        WHERE IdUser = p_user AND Etat <> 'DEVIS';

    -- quand il n'y a plus de commande a lire, on met v_fini a 1
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_fini = 1;

    OPEN cur_commandes;
    boucle: LOOP
        FETCH cur_commandes INTO v_num;
        IF v_fini = 1 THEN
            LEAVE boucle;
        END IF;

        SET v_total = fn_total_commande(v_num);

        SELECT COALESCE(SUM(montant), 0) INTO v_paye
        FROM Reglement
        WHERE numeroCommande = v_num AND statutPaiement = 'VALIDE';

        IF v_total > v_paye THEN
            SET v_impayes = v_impayes + (v_total - v_paye);
        END IF;
    END LOOP;
    CLOSE cur_commandes;

    RETURN v_impayes;
END$$

-- ---------------------------------------------------------------
-- 2. PROCEDURES
-- ---------------------------------------------------------------

-- Verifie qu'il y a assez de stock pour chaque ligne de la commande.
-- Si un produit manque, on declenche une erreur avec SIGNAL.
CREATE PROCEDURE sp_valider_stock(IN p_num INT)
READS SQL DATA
BEGIN
    DECLARE v_fini  INT DEFAULT 0;
    DECLARE v_prod  INT;
    DECLARE v_qte   INT;
    DECLARE v_stock INT;

    -- le curseur : les lignes de la commande
    DECLARE cur_lignes CURSOR FOR
        SELECT IdProduit, qte FROM LigneCommande WHERE numeroCommande = p_num;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_fini = 1;

    OPEN cur_lignes;
    boucle: LOOP
        FETCH cur_lignes INTO v_prod, v_qte;
        IF v_fini = 1 THEN
            LEAVE boucle;
        END IF;

        -- FOR UPDATE : personne d'autre ne modifie ce produit pendant ce temps
        SELECT Stock INTO v_stock FROM Produit WHERE IdProduit = v_prod FOR UPDATE;

        IF v_stock < v_qte THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Stock insuffisant pour un produit';
        END IF;
    END LOOP;
    CLOSE cur_lignes;
END$$

-- Transforme un devis en commande.
-- A appeler DANS une transaction : c'est l'appelant qui fait COMMIT ou ROLLBACK,
-- pour que la validation et le paiement reussissent ou echouent ensemble.
CREATE PROCEDURE sp_valider_commande(IN p_num INT)
MODIFIES SQL DATA
BEGIN
    DECLARE v_user INT;
    DECLARE v_etat VARCHAR(10);

    -- en cas d'erreur : on la renvoie a l'appelant, qui fait le ROLLBACK
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        RESIGNAL;
    END;

    SELECT IdUser, Etat INTO v_user, v_etat
    FROM Commande WHERE numeroCommande = p_num FOR UPDATE;

    IF v_user IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Commande inconnue';
    END IF;
    IF v_etat <> 'DEVIS' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Seul un devis peut etre valide';
    END IF;
    IF fn_total_commande(p_num) = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Commande vide';
    END IF;
    IF fn_impayes_client(v_user) > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Commande refusee : le client a des impayes';
    END IF;

    CALL sp_valider_stock(p_num);

    -- ce UPDATE declenche le trigger trg_commande_validee
    UPDATE Commande SET Etat = 'COMMANDE', DateCommande = NOW()
    WHERE numeroCommande = p_num;
END$$

-- Enregistre le paiement complet d'une commande
CREATE PROCEDURE sp_payer_commande(IN p_num INT, IN p_mode VARCHAR(20))
MODIFIES SQL DATA
BEGIN
    INSERT INTO Reglement (numeroCommande, modePaiement, montant, statutPaiement)
    VALUES (p_num, p_mode, fn_total_commande(p_num), 'VALIDE');
END$$

-- ---------------------------------------------------------------
-- 3. TRIGGERS
-- ---------------------------------------------------------------

-- Quand un devis devient une commande : le stock baisse
-- et le nombre d'achats de chaque produit augmente
CREATE TRIGGER trg_commande_validee
AFTER UPDATE ON Commande
FOR EACH ROW
BEGIN
    IF OLD.Etat = 'DEVIS' AND NEW.Etat <> 'DEVIS' THEN
        UPDATE Produit p
        JOIN LigneCommande l ON l.IdProduit = p.IdProduit
        SET p.Stock    = p.Stock - l.qte,
            p.NbrAchat = p.NbrAchat + l.qte
        WHERE l.numeroCommande = NEW.numeroCommande;
    END IF;
END$$

-- Quand un reglement est valide : le client gagne des points (1 euro = 1 point)
CREATE TRIGGER trg_reglement_points
AFTER INSERT ON Reglement
FOR EACH ROW
BEGIN
    IF NEW.statutPaiement = 'VALIDE' THEN
        UPDATE `User`
        SET PtsFidelite = PtsFidelite + FLOOR(NEW.montant)
        WHERE IdUser = (SELECT IdUser FROM Commande
                        WHERE numeroCommande = NEW.numeroCommande);
    END IF;
END$$

-- Quand un avis est ajoute : on recalcule la note moyenne du produit
CREATE TRIGGER trg_avis_note
AFTER INSERT ON Avis
FOR EACH ROW
BEGIN
    UPDATE Produit
    SET Note = (SELECT AVG(etoile) FROM Avis WHERE IdProduit = NEW.IdProduit)
    WHERE IdProduit = NEW.IdProduit;
END$$

DELIMITER ;
