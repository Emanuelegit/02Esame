<?php

function ControlloForm(): array {
    // 1. Avvia la sessione SUBITO in cima, prima di qualsiasi output HTML o echo
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    require_once './funzioni_php/layout.php';
    require_once './funzioni_php/form-contatti.php';

    $file = file_get_contents('mio-sito.json');
    $dati = json_decode($file, true);

    $form = new Contatti();
    $daRipopolare = []; // contiene i valori da rimettere nei campi SOLO in caso di errore
    $errore = '';       // Messaggio di errore 

    // 2. Gestione dell'invio del form quando arriva una richiesta POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Recupero e ripulisco dagli spazi esterni tutti i campi inviati
        $valori = [
            'nome'      => trim($_POST['nome'] ?? ''),
            'cognome'   => trim($_POST['cognome'] ?? ''),
            'email'     => trim($_POST['email'] ?? ''),
            'telefono'  => trim($_POST['telefono'] ?? ''),
            'oggetto'   => trim($_POST['oggetto'] ?? ''),
            'servizio'  => trim($_POST['servizio'] ?? ''),
            'messaggio' => trim($_POST['messaggio'] ?? '')
        ];

        // Controllo se la checkbox della Privacy Policy è stata spuntata
        $privacyAccettata = isset($_POST['Spunta']);

        // Controllo su telefono per evitare punti e/o caratteri indesiderati
        $controllo_telefono = preg_replace('/[\s\-\.]/', '', $valori['telefono']);

        // Se c'è un errore, salva i dati in $daRipopolare
        if (
            empty($valori['nome']) ||
            empty($valori['cognome']) ||
            empty($valori['email']) ||
            empty($valori['telefono']) ||
            empty($valori['oggetto']) ||
            empty($valori['servizio']) ||
            empty($valori['messaggio']) ||
            !$privacyAccettata
        ) {
            $errore = "Errore: compila tutti i campi obbligatori e accetta la Privacy Policy!";
            $daRipopolare = $valori;
        } elseif (!filter_var($valori['email'], FILTER_VALIDATE_EMAIL)) {
            $errore = "Errore: l'indirizzo email non è valido!";
            $daRipopolare = $valori;
        } elseif (!preg_match('/^\+?[0-9]{6,15}$/', $controllo_telefono)) {
            $errore = "Errore: il numero di telefono non è valido!";
            $daRipopolare = $valori;
        } else {
            require_once __DIR__ . '/../admin/connessione.php';

            $stmt = $conn->prepare(
                "INSERT INTO contatti (nome, cognome, email, telefono, oggetto, servizio, messaggio) VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            if ($stmt) {
                $stmt->bind_param(
                    "sssssss",
                    $valori['nome'],
                    $valori['cognome'],
                    $valori['email'],
                    $valori['telefono'],
                    $valori['oggetto'],
                    $valori['servizio'],
                    $valori['messaggio']
                );

                if ($stmt->execute()) {
                    $stmt->close();
                    $_SESSION['flash_successo'] = "Richiesta inviata con successo!";
                    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '#contatti');
                    exit;
                }

                $errore = "Errore durante il salvataggio della richiesta.";
                $daRipopolare = $valori;
                $stmt->close();
            } else {
                $errore = "Errore nella preparazione della query.";
                $daRipopolare = $valori;
            }
        }
    }

    // Recupera l'eventuale messaggio di successo dopo il redirect e lo cancella subito, così al prossimo refresh non comparirà più
    $messaggioSuccesso = $_SESSION['flash_successo'] ?? '';
    unset($_SESSION['flash_successo']);

    return [
        'form'              => $form,
        'daRipopolare'      => $daRipopolare,
        'errore'            => $errore,
        'messaggioSuccesso' => $messaggioSuccesso,
        'dati'              => $dati,
    ];
}


?>