CREATE DATABASE IF NOT EXISTS BD_Spinova CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE BD_Spinova;

DROP TABLE IF EXISTS Avis, Reglement, LigneCommande, Commande, LignePanier, Panier,
    ProduitApparente, ProduitRegroupement, Composition, Produit, Regroupement, Categorie,
    Carte, Adresse, `User`, Admin;

CREATE TABLE Admin (
    IdAdmin INT AUTO_INCREMENT PRIMARY KEY,
    mdp     VARCHAR(255) NOT NULL
);

CREATE TABLE `User` (
    IdUser      INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(50)  NOT NULL,
    prenom      VARCHAR(50)  NOT NULL,
    mdp         VARCHAR(255) NOT NULL,
    mail        VARCHAR(150) NOT NULL UNIQUE,
    num         VARCHAR(20),
    PtsFidelite INT NOT NULL DEFAULT 0,
    CONSTRAINT ck_user_pts CHECK (PtsFidelite >= 0)
);

CREATE TABLE Adresse (
    IdAdresse  INT AUTO_INCREMENT PRIMARY KEY,
    IdUser     INT NOT NULL,
    libelle    VARCHAR(50),
    rue        VARCHAR(200) NOT NULL,
    codePostal CHAR(5)      NOT NULL,
    ville      VARCHAR(100) NOT NULL,
    pays       VARCHAR(60)  NOT NULL DEFAULT 'France',
    CONSTRAINT fk_adresse_user FOREIGN KEY (IdUser) REFERENCES `User`(IdUser) ON DELETE CASCADE
);

CREATE TABLE Carte (
    IdCarte    INT AUTO_INCREMENT PRIMARY KEY,
    IdUser     INT NOT NULL UNIQUE,
    Numero     VARCHAR(19) NOT NULL,
    DateLimite DATE        NOT NULL,
    CONSTRAINT fk_carte_user FOREIGN KEY (IdUser) REFERENCES `User`(IdUser) ON DELETE CASCADE
);

CREATE TABLE Categorie (
    NomCategorie    VARCHAR(100) PRIMARY KEY,
    ParentCategorie VARCHAR(100),
    CONSTRAINT fk_categorie_parent FOREIGN KEY (ParentCategorie) REFERENCES Categorie(NomCategorie)
);

CREATE TABLE Regroupement (
    IdRegroupement INT AUTO_INCREMENT PRIMARY KEY,
    libelle        VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE Produit (
    IdProduit    INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(150) NOT NULL,
    prix         DECIMAL(8,2) NOT NULL,
    NomCategorie VARCHAR(100) NOT NULL,
    Coloris      VARCHAR(50)  NOT NULL,
    Commentaire  TEXT,
    DteAjout     DATE         NOT NULL,
    Matiere      VARCHAR(60),
    NbrAchat     INT          NOT NULL DEFAULT 0,
    Note         DECIMAL(3,2) NOT NULL DEFAULT 0,
    Stock        INT          NOT NULL DEFAULT 0,
    taille       VARCHAR(30),
    poids        DECIMAL(7,1),
    vitesse      TINYINT,
    degats       TINYINT,
    stockMin     INT          NOT NULL DEFAULT 0,
    stockMax     INT          NOT NULL DEFAULT 10000,
    CONSTRAINT fk_produit_categorie FOREIGN KEY (NomCategorie) REFERENCES Categorie(NomCategorie),
    CONSTRAINT ck_produit_prix  CHECK (prix > 0),
    CONSTRAINT ck_produit_nbr   CHECK (NbrAchat >= 0),
    CONSTRAINT ck_produit_note  CHECK (Note BETWEEN 0 AND 5),
    CONSTRAINT ck_produit_stock CHECK (Stock >= 0),
    CONSTRAINT ck_produit_poids   CHECK (poids > 0),
    CONSTRAINT ck_produit_vitesse CHECK (vitesse BETWEEN 0 AND 10),
    CONSTRAINT ck_produit_degats  CHECK (degats BETWEEN 0 AND 10),
    CONSTRAINT ck_produit_seuils  CHECK (stockMin >= 0 AND stockMin <= stockMax)
);

-- Contenu des produits composes (packs)
CREATE TABLE Composition (
    IdPack    INT,
    IdProduit INT,
    qte       INT NOT NULL DEFAULT 1,
    PRIMARY KEY (IdPack, IdProduit),
    CONSTRAINT fk_compo_pack FOREIGN KEY (IdPack) REFERENCES Produit(IdProduit),
    CONSTRAINT fk_compo_produit FOREIGN KEY (IdProduit) REFERENCES Produit(IdProduit),
    CONSTRAINT ck_compo_qte CHECK (qte > 0)
);

CREATE TABLE ProduitRegroupement (
    IdProduit      INT,
    IdRegroupement INT,
    PRIMARY KEY (IdProduit, IdRegroupement),
    CONSTRAINT fk_pr_produit FOREIGN KEY (IdProduit) REFERENCES Produit(IdProduit) ON DELETE CASCADE,
    CONSTRAINT fk_pr_regroupement FOREIGN KEY (IdRegroupement) REFERENCES Regroupement(IdRegroupement) ON DELETE CASCADE
);

CREATE TABLE ProduitApparente (
    IdProduit1 INT,
    IdProduit2 INT,
    PRIMARY KEY (IdProduit1, IdProduit2),
    CONSTRAINT fk_pa_produit1 FOREIGN KEY (IdProduit1) REFERENCES Produit(IdProduit),
    CONSTRAINT fk_pa_produit2 FOREIGN KEY (IdProduit2) REFERENCES Produit(IdProduit),
    CONSTRAINT ck_pa_distinct CHECK (IdProduit1 <> IdProduit2)
);

CREATE TABLE Panier (
    IdPanier INT AUTO_INCREMENT PRIMARY KEY,
    IdUser   INT NOT NULL UNIQUE,
    dateMaj  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_panier_user FOREIGN KEY (IdUser) REFERENCES `User`(IdUser) ON DELETE CASCADE
);

CREATE TABLE LignePanier (
    IdPanier  INT,
    IdProduit INT,
    qte       INT NOT NULL,
    PRIMARY KEY (IdPanier, IdProduit),
    CONSTRAINT fk_lp_panier FOREIGN KEY (IdPanier) REFERENCES Panier(IdPanier) ON DELETE CASCADE,
    CONSTRAINT fk_lp_produit FOREIGN KEY (IdProduit) REFERENCES Produit(IdProduit) ON DELETE CASCADE,
    CONSTRAINT ck_lp_qte CHECK (qte > 0)
);

CREATE TABLE Commande (
    numeroCommande INT AUTO_INCREMENT PRIMARY KEY,
    IdUser         INT NULL,
    DateCommande   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Etat           ENUM('DEVIS','COMMANDE','PREPARE','LIVRE','FINI') NOT NULL,
    AdrLivraison   VARCHAR(255) NOT NULL,
    AdrFacturation VARCHAR(255) NOT NULL,
    Contact        VARCHAR(100) NOT NULL,
    CONSTRAINT fk_commande_user FOREIGN KEY (IdUser) REFERENCES `User`(IdUser) ON DELETE SET NULL
);

CREATE TABLE LigneCommande (
    numeroCommande INT,
    IdProduit      INT,
    qte            INT NOT NULL,
    prixUnitaire   DECIMAL(8,2) NOT NULL,
    PRIMARY KEY (numeroCommande, IdProduit),
    CONSTRAINT fk_lc_commande FOREIGN KEY (numeroCommande) REFERENCES Commande(numeroCommande),
    CONSTRAINT fk_lc_produit FOREIGN KEY (IdProduit) REFERENCES Produit(IdProduit),
    CONSTRAINT ck_lc_qte CHECK (qte > 0),
    CONSTRAINT ck_lc_prix CHECK (prixUnitaire > 0)
);

CREATE TABLE Reglement (
    IdReglement    INT AUTO_INCREMENT PRIMARY KEY,
    numeroCommande INT NOT NULL,
    modePaiement   ENUM('CARTE_BANCAIRE','PAYPAL','VIREMENT') NOT NULL,
    montant        DECIMAL(10,2) NOT NULL,
    statutPaiement ENUM('EN_ATTENTE','VALIDE','REFUSE','REMBOURSE') NOT NULL,
    dateReglement  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reglement_commande FOREIGN KEY (numeroCommande) REFERENCES Commande(numeroCommande),
    CONSTRAINT ck_reglement_montant CHECK (montant > 0)
);

-- La FK vers LigneCommande garantit qu'on ne note qu'un produit reellement commande
CREATE TABLE Avis (
    numeroCommande INT,
    IdProduit      INT,
    etoile         TINYINT NOT NULL,
    Commentaire    TEXT,
    reponse        TEXT,
    PRIMARY KEY (numeroCommande, IdProduit),
    CONSTRAINT fk_avis_ligne FOREIGN KEY (numeroCommande, IdProduit)
        REFERENCES LigneCommande(numeroCommande, IdProduit),
    CONSTRAINT ck_avis_etoile CHECK (etoile BETWEEN 1 AND 5)
);
