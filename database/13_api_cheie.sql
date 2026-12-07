-- IQ SERVICE - Ziua 27
-- Cheia API a fiecărui utilizator: cu ea, un alt program poate citi solicitările fără login.
-- Se rulează O SINGURĂ DATĂ în phpMyAdmin, pe baza iq_service.
 
ALTER TABLE utilizatori
    ADD api_cheie_hash CHAR(64) NULL UNIQUE AFTER parola_hash;
