DROP DATABASE IF EXISTS Musicode_21_9;
CREATE DATABASE Musicode_21_9;
USE Musicode_21_9;

CREATE TABLE UTILISATEUR(
   mail_util VARCHAR(50),
   nom_util VARCHAR(50) NOT NULL,
   mdp_util VARCHAR(50) NOT NULL,
   PRIMARY KEY(mail_util)
);

CREATE TABLE MUSIQUE(   
   id_mus VARCHAR(50),
   nom_mus VARCHAR(50) NOT NULL,
   aut_mus VARCHAR(50) NOT NULL,
   dur_mus BIGINT NOT NULL,
   alb_mus VARCHAR(50),
   PRIMARY KEY(id_mus)
);

CREATE TABLE BIBLIOTHEQUE(
   mail_util VARCHAR(50),
   id_mus VARCHAR(50),
   note INT,
   id_bibl VARCHAR(50) NOT NULL,
   PRIMARY KEY(mail_util, id_mus),
   FOREIGN KEY(mail_util) REFERENCES UTILISATEUR(mail_util),
   FOREIGN KEY(id_mus) REFERENCES MUSIQUE(id_mus)
);
