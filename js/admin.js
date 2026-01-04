function mostraConferma(id, utente, campo, data, turno) {
            document.getElementById('modalConferma').style.display = 'block';
            document.getElementById('prenotazioneIdInput').value = id;
            document.getElementById('testoConferma').innerHTML = 
                'Sei sicuro di voler cancellare questa prenotazione?<br><br>' +
                '<strong>Utente:</strong> ' + utente + '<br>' +
                '<strong>Campo:</strong> ' + campo + '<br>' +
                '<strong>Data:</strong> ' + data + '<br>' +
                '<strong>Turno:</strong> ' + turno;
        }

        function chiudiConferma() {
            document.getElementById('modalConferma').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalConferma');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }