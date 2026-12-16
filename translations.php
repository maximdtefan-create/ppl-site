<?php
/**
 * language: PHP, file: translations.php, target: PHP 7.4+/8.x
 * Source strings are English. Columns: en | fr | es | de | pl | ro | it | pt
 */

function site_translation_table(): array
{
    static $table = null;
    if ($table !== null) {
        return $table;
    }

    $raw = <<<'LANGS'
Home|Accueil|Inicio|Startseite|Strona główna|Acasă|Home|Início
About|À propos|Acerca de|Über|O nas|Despre|Informazioni|Sobre
About Us|À propos de nous|Acerca de nosotros|Über uns|O nas|Despre noi|Chi siamo|Sobre nós
Contact|Contact|Contacto|Kontakt|Kontakt|Contact|Contatti|Contacto
Contact Us|Nous contacter|Contáctanos|Kontaktieren Sie uns|Skontaktuj się z nami|Contactați-ne|Contattaci|Fale conosco
Services|Services|Servicios|Dienstleistungen|Usługi|Servicii|Servizi|Serviços
Products|Produits|Productos|Produkte|Produkty|Produse|Prodotti|Produtos
Portfolio|Portfolio|Portafolio|Portfolio|Portfolio|Portofoliu|Portfolio|Portfólio
Gallery|Galerie|Galería|Galerie|Galeria|Galerie|Galleria|Galeria
News|Actualités|Noticias|Nachrichten|Aktualności|Știri|Notizie|Notícias
Blog|Blog|Blog|Blog|Blog|Blog|Blog|Blog
Login|Connexion|Iniciar sesión|Anmelden|Zaloguj się|Autentificare|Accedi|Entrar
Log In|Se connecter|Iniciar sesión|Einloggen|Zaloguj się|Autentificare|Accedi|Entrar
Sign In|Connexion|Iniciar sesión|Anmelden|Zaloguj się|Autentificare|Accedi|Entrar
Register|S'inscrire|Registrarse|Registrieren|Zarejestruj się|Înregistrare|Registrati|Registrar-se
Sign Up|S'inscrire|Registrarse|Registrieren|Zarejestruj się|Înregistrare|Registrati|Cadastrar-se
Logout|Déconnexion|Cerrar sesión|Abmelden|Wyloguj się|Deconectare|Esci|Sair
Log Out|Se déconnecter|Cerrar sesión|Abmelden|Wyloguj się|Deconectare|Esci|Sair
Account|Compte|Cuenta|Konto|Konto|Cont|Account|Conta
My Account|Mon compte|Mi cuenta|Mein Konto|Moje konto|Contul meu|Il mio account|Minha conta
Profile|Profil|Perfil|Profil|Profil|Profil|Profilo|Perfil
Settings|Paramètres|Ajustes|Einstellungen|Ustawienia|Setări|Impostazioni|Configurações
Dashboard|Tableau de bord|Panel|Übersicht|Panel|Panou|Cruscotto|Painel
Panel|Panneau|Panel|Bedienfeld|Panel|Panou|Pannello|Painel
Admin|Administrateur|Administrador|Administrator|Administrator|Administrator|Amministratore|Administrador
Search|Rechercher|Buscar|Suchen|Szukaj|Caută|Cerca|Buscar
Search...|Rechercher...|Buscar...|Suchen...|Szukaj...|Caută...|Cerca...|Buscar...
Submit|Envoyer|Enviar|Senden|Wyślij|Trimite|Invia|Enviar
Send|Envoyer|Enviar|Senden|Wyślij|Trimite|Invia|Enviar
Save|Enregistrer|Guardar|Speichern|Zapisz|Salvează|Salva|Salvar
Cancel|Annuler|Cancelar|Abbrechen|Anuluj|Anulează|Annulla|Cancelar
Delete|Supprimer|Eliminar|Löschen|Usuń|Șterge|Elimina|Excluir
Edit|Modifier|Editar|Bearbeiten|Edytuj|Editează|Modifica|Editar
Update|Mettre à jour|Actualizar|Aktualisieren|Aktualizuj|Actualizează|Aggiorna|Atualizar
Add|Ajouter|Añadir|Hinzufügen|Dodaj|Adaugă|Aggiungi|Adicionar
Remove|Retirer|Quitar|Entfernen|Usuń|Elimină|Rimuovi|Remover
View|Voir|Ver|Ansehen|Zobacz|Vezi|Visualizza|Ver
Details|Détails|Detalles|Details|Szczegóły|Detalii|Dettagli|Detalhes
More|Plus|Más|Mehr|Więcej|Mai|Altro|Mais
Read More|Lire la suite|Leer más|Weiterlesen|Czytaj więcej|Citește mai mult|Leggi tutto|Ler mais
Back|Retour|Volver|Zurück|Wstecz|Înapoi|Indietro|Voltar
Next|Suivant|Siguiente|Weiter|Dalej|Înainte|Avanti|Próximo
Previous|Précédent|Anterior|Zurück|Poprzedni|Înapoi|Indietro|Anterior
Continue|Continuer|Continuar|Fortfahren|Kontynuuj|Continuă|Continua|Continuar
Confirm|Confirmer|Confirmar|Bestätigen|Potwierdź|Confirmă|Conferma|Confirmar
Yes|Oui|Sí|Ja|Tak|Da|Sì|Sim
No|Non|No|Nein|Nie|Nu|No|Não
OK|OK|Aceptar|OK|OK|OK|OK|OK
Close|Fermer|Cerrar|Schließen|Zamknij|Închide|Chiudi|Fechar
Open|Ouvrir|Abrir|Öffnen|Otwórz|Deschide|Apri|Abrir
Menu|Menu|Menú|Menü|Menu|Meniu|Menu|Menu
Language|Langue|Idioma|Sprache|Język|Limbă|Lingua|Idioma
Select Language|Choisir une langue|Seleccionar idioma|Sprache auswählen|Wybierz język|Alege limba|Seleziona lingua|Selecione o idioma
Welcome|Bienvenue|Bienvenido|Willkommen|Witamy|Bine ați venit|Benvenuto|Bem-vindo
Welcome back|Bon retour|Bienvenido de nuevo|Willkommen zurück|Witamy ponownie|Bine ai revenit|Bentornato|Bem-vindo de volta
Hello|Bonjour|Hola|Hallo|Cześć|Salut|Ciao|Olá
Good morning|Bonjour|Buenos días|Guten Morgen|Dzień dobry|Bună dimineața|Buongiorno|Bom dia
Good evening|Bonsoir|Buenas noches|Guten Abend|Dobry wieczór|Bună seara|Buonasera|Boa noite
Download|Télécharger|Descargar|Herunterladen|Pobierz|Descarcă|Scarica|Baixar
Upload|Téléverser|Subir|Hochladen|Wgraj|Încarcă|Carica|Enviar
File|Fichier|Archivo|Datei|Plik|Fișier|File|Arquivo
Files|Fichiers|Archivos|Dateien|Pliki|Fișiere|File|Arquivos
Name|Nom|Nombre|Name|Nazwa|Nume|Nome|Nome
Email|E-mail|Correo electrónico|E-Mail|E-mail|E-mail|E-mail|E-mail
E-mail|E-mail|Correo electrónico|E-Mail|E-mail|E-mail|E-mail|E-mail
Phone|Téléphone|Teléfono|Telefon|Telefon|Telefon|Telefono|Telefone
Password|Mot de passe|Contraseña|Passwort|Hasło|Parolă|Password|Senha
Confirm Password|Confirmer le mot de passe|Confirmar contraseña|Passwort bestätigen|Potwierdź hasło|Confirmă parola|Conferma password|Confirmar senha
Remember me|Se souvenir de moi|Recordarme|Angemeldet bleiben|Zapamiętaj mnie|Ține-mă minte|Ricordami|Lembrar de mim
Forgot password?|Mot de passe oublié ?|¿Olvidaste tu contraseña?|Passwort vergessen?|Nie pamiętasz hasła?|Ai uitat parola?|Password dimenticata?|Esqueceu a senha?
Address|Adresse|Dirección|Adresse|Adres|Adresă|Indirizzo|Endereço
City|Ville|Ciudad|Stadt|Miasto|Oraș|Città|Cidade
Country|Pays|País|Land|Kraj|Țară|Paese|País
Zip Code|Code postal|Código postal|Postleitzahl|Kod pocztowy|Cod poștal|CAP|Código postal
Message|Message|Mensaje|Nachricht|Wiadomość|Mesaj|Messaggio|Mensagem
Subject|Objet|Asunto|Betreff|Temat|Subiect|Oggetto|Assunto
Date|Date|Fecha|Datum|Data|Dată|Data|Data
Time|Heure|Hora|Uhrzeit|Godzina|Ora|Ora|Hora
Price|Prix|Precio|Preis|Cena|Preț|Prezzo|Preço
Total|Total|Total|Gesamt|Razem|Total|Totale|Total
Cart|Panier|Carrito|Warenkorb|Koszyk|Coș|Carrello|Carrinho
Checkout|Commande|Pagar|Kasse|Zamówienie|Finalizare comandă|Checkout|Finalizar compra
Order|Commande|Pedido|Bestellung|Zamówienie|Comandă|Ordine|Pedido
Orders|Commandes|Pedidos|Bestellungen|Zamówienia|Comenzi|Ordini|Pedidos
Payment|Paiement|Pago|Zahlung|Płatność|Plată|Pagamento|Pagamento
Status|Statut|Estado|Status|Status|Stare|Stato|Status
Active|Actif|Activo|Aktiv|Aktywny|Activ|Attivo|Ativo
Inactive|Inactif|Inactivo|Inaktiv|Nieaktywny|Inactiv|Inattivo|Inativo
Loading...|Chargement...|Cargando...|Lädt...|Ładowanie...|Se încarcă...|Caricamento...|Carregando...
Please wait...|Veuillez patienter...|Por favor, espere...|Bitte warten...|Proszę czekać...|Vă rugăm să așteptați...|Attendere prego...|Aguarde...
Error|Erreur|Error|Fehler|Błąd|Eroare|Errore|Erro
Success|Succès|Éxito|Erfolg|Sukces|Succes|Successo|Sucesso
Warning|Avertissement|Advertencia|Warnung|Ostrzeżenie|Avertisment|Avviso|Aviso
Information|Information|Información|Information|Informacja|Informație|Informazioni|Informação
Not found|Introuvable|No encontrado|Nicht gefunden|Nie znaleziono|Nu a fost găsit|Non trovato|Não encontrado
Access denied|Accès refusé|Acceso denegado|Zugriff verweigert|Odmowa dostępu|Acces refuzat|Accesso negato|Acesso negado
Invalid request|Requête invalide|Solicitud inválida|Ungültige Anfrage|Nieprawidłowe żądanie|Cerere invalidă|Richiesta non valida|Solicitação inválida
Try again|Réessayer|Inténtalo de nuevo|Erneut versuchen|Spróbuj ponownie|Încearcă din nou|Riprova|Tente novamente
All rights reserved|Tous droits réservés|Todos los derechos reservados|Alle Rechte vorbehalten|Wszelkie prawa zastrzeżone|Toate drepturile rezervate|Tutti i diritti riservati|Todos os direitos reservados
Privacy Policy|Politique de confidentialité|Política de privacidad|Datenschutz|Polityka prywatności|Politica de confidențialitate|Informativa sulla privacy|Política de privacidade
Terms of Service|Conditions d'utilisation|Términos de servicio|Nutzungsbedingungen|Warunki korzystania|Termeni de utilizare|Termini di servizio|Termos de serviço
Terms & Conditions|Conditions générales|Términos y condiciones|Allgemeine Geschäftsbedingungen|Warunki i postanowienia|Termeni și condiții|Termini e condizioni|Termos e condições
Follow Us|Suivez-nous|Síguenos|Folgen Sie uns|Obserwuj nas|Urmărește-ne|Seguici|Siga-nos
Subscribe|S'abonner|Suscribirse|Abonnieren|Subskrybuj|Abonează-te|Iscriviti|Inscrever-se
Newsletter|Newsletter|Boletín|Newsletter|Newsletter|Newsletter|Newsletter|Newsletter
Copyright|Copyright|Copyright|Urheberrecht|Copyright|Copyright|Copyright|Copyright
Powered by|Propulsé par|Desarrollado por|Angetrieben von|Napędzane przez|Susținut de|Realizzato da|Desenvolvido por
Step|Étape|Paso|Schritt|Krok|Pas|Passo|Etapa
Steps|Étapes|Pasos|Schritte|Kroki|Pași|Passi|Etapas
Start|Démarrer|Comenzar|Start|Rozpocznij|Începe|Inizia|Começar
Finish|Terminer|Finalizar|Abschließen|Zakończ|Finalizează|Finisci|Concluir
Complete|Terminé|Completado|Abgeschlossen|Ukończone|Finalizat|Completato|Concluído
In progress|En cours|En progreso|In Bearbeitung|W toku|În desfășurare|In corso|Em andamento
Pending|En attente|Pendiente|Ausstehend|Oczekujące|În așteptare|In attesa|Pendente
Approved|Approuvé|Aprobado|Genehmigt|Zatwierdzone|Aprobat|Approvato|Aprovado
Rejected|Rejeté|Rechazado|Abgelehnt|Odrzucone|Respins|Rifiutato|Rejeitado
User|Utilisateur|Usuario|Benutzer|Użytkownik|Utilizator|Utente|Usuário
Users|Utilisateurs|Usuarios|Benutzer|Użytkownicy|Utilizatori|Utenti|Usuários
Customer|Client|Cliente|Kunde|Klient|Client|Cliente|Cliente
Customers|Clients|Clientes|Kunden|Klienci|Clienți|Clienti|Clientes
English|Anglais|Inglés|Englisch|Angielski|Engleză|Inglese|Inglês
French|Français|Francés|Französisch|Francuski|Franceză|Francese|Francês
Spanish|Espagnol|Español|Spanisch|Hiszpański|Spaniolă|Spagnolo|Espanhol
Spanich|Espagnol|Español|Spanisch|Hiszpański|Spaniolă|Spagnolo|Espanhol
German|Allemand|Alemán|Deutsch|Niemiecki|Germană|Tedesco|Alemão
Deutsch|Allemand|Alemán|Deutsch|Niemiecki|Germană|Tedesco|Alemão
Deutsh|Allemand|Alemán|Deutsch|Niemiecki|Germană|Tedesco|Alemão
Polish|Polonais|Polaco|Polnisch|Polski|Poloneză|Polacco|Polonês
Romanian|Roumain|Rumano|Rumänisch|Rumuński|Română|Rumeno|Romeno
Italian|Italien|Italiano|Italienisch|Włoski|Italiană|Italiano|Italiano
Portuguese|Portugais|Portugués|Portugiesisch|Portugalski|Portugheză|Portoghese|Português
Portuguesse|Portugais|Portugués|Portugiesisch|Portugalski|Portugheză|Portoghese|Português
Enter OTP code|Entrez le code OTP|Introduce el código OTP|OTP-Code eingeben|Wpisz kod OTP|Introduceți codul OTP|Inserisci il codice OTP|Insira o código OTP
E-Mail Code Verification|Vérification du code e-mail|Verificación del código de correo electrónico|E-Mail-Code-Verifikation|Weryfikacja kodu e-mail|Verificarea codului de e-mail|Verifica del codice e-mail|Verificação do código de e-mail
A one-time code has been sent to your email address. Please enter the code to confirm your identity. You have 3 attempts.|Un code à usage unique a été envoyé à votre adresse e-mail. Veuillez saisir le code pour confirmer votre identité. Vous disposez de 3 tentatives.|Se ha enviado un código de un solo uso a tu dirección de correo electrónico. Introduce el código para confirmar tu identidad. Tienes 3 intentos.|Ein Einmalcode wurde an Ihre E-Mail-Adresse gesendet. Bitte geben Sie den Code ein, um Ihre Identität zu bestätigen. Sie haben 3 Versuche.|Jednorazowy kod został wysłany na Twój adres e-mail. Wpisz kod, aby potwierdzić tożsamość. Masz 3 próby.|Un cod de unică folosință a fost trimis la adresa ta de e-mail. Te rugăm să introduci codul pentru a-ți confirma identitatea. Ai 3 încercări.|È stato inviato un codice monouso al tuo indirizzo e-mail. Inserisci il codice per confermare la tua identità. Hai 3 tentativi.|Um código de uso único foi enviado para o seu endereço de e-mail. Insira o código para confirmar sua identidade. Você tem 3 tentativas.
Enter the code you received and click "Continue" to confirm the process.|Saisissez le code reçu et cliquez sur « Continuer » pour confirmer le processus.|Introduce el código recibido y haz clic en "Continuar" para confirmar el proceso.|Geben Sie den erhaltenen Code ein und klicken Sie auf "Fortfahren", um den Vorgang zu bestätigen.|Wpisz otrzymany kod i kliknij „Kontynuuj”, aby potwierdzić proces.|Introdu codul primit și apasă „Continuă” pentru a confirma procesul.|Inserisci il codice ricevuto e fai clic su "Continua" per confermare il processo.|Insira o código recebido e clique em "Continuar" para confirmar o processo.
The code you entered is invalid.|Le code saisi est invalide.|El código introducido no es válido.|Der eingegebene Code ist ungültig.|Wprowadzony kod jest nieprawidłowy.|Codul introdus este invalid.|Il codice inserito non è valido.|O código inserido é inválido.
Provider:|Fournisseur :|Proveedor:|Anbieter:|Dostawca:|Furnizor:|Fornitore:|Provedor:
Date and time:|Date et heure :|Fecha y hora:|Datum und Uhrzeit:|Data i godzina:|Data și ora:|Data e ora:|Data e hora:
E-Mail Code:|Code e-mail :|Código de correo electrónico:|E-Mail-Code:|Kod e-mail:|Cod e-mail:|Codice e-mail:|Código de e-mail:
Enter code|Entrez le code|Introduce el código|Code eingeben|Wpisz kod|Introduceți codul|Inserisci il codice|Insira o código
Processing...|Traitement...|Procesando...|Verarbeitung...|Przetwarzanie...|Se procesează...|Elaborazione...|Processando...
This information will not be shared with third parties|Ces informations ne seront pas partagées avec des tiers|Esta información no se compartirá con terceros|Diese Informationen werden nicht an Dritte weitergegeben|Te informacje nie zostaną udostępnione stronom trzecim|Aceste informații nu vor fi partajate cu terți|Queste informazioni non saranno condivise con terzi|Estas informações não serão compartilhadas com terceiros
LANGS;

    $codes = ['en', 'fr', 'es', 'de', 'pl', 'ro', 'it', 'pt'];
    $table = array_fill_keys($codes, []);

    foreach (preg_split('/\R/u', $raw) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '|') === false) {
            continue;
        }

        $cols = array_map('trim', explode('|', $line));
        if (count($cols) < count($codes)) {
            continue;
        }

        $source = $cols[0];
        foreach ($codes as $i => $code) {
            $value = $cols[$i] ?? '';
            $table[$code][$source] = $value === '' ? $source : $value;
        }
    }

    require_once __DIR__ . '/language_packs.php';
    site_register_language_packs($table);

    // Exact copy rendered by the Steps pages (form labels, errors, headings).
    // Curated rows above win where both define the same source string.
    require_once __DIR__ . '/site_copy_packs.php';
    foreach (site_copy_translation_table() as $code => $pack) {
        if (!isset($table[$code]) || !is_array($table[$code])) {
            $table[$code] = [];
        }
        if (is_array($pack)) {
            $table[$code] += $pack;
        }
    }

    return $table;
}
