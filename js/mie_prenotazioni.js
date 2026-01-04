function mostraConferma(id, campo, data, turno) {
    document.getElementById('modalConferma').style.display = 'block';
    document.getElementById('prenotazioneIdInput').value = id;
    document.getElementById('testoConferma').innerHTML = 
        'Sei sicuro di voler cancellare la prenotazione?<br><br>' +
        '<strong>' + campo + '</strong><br>' +
        data + '<br>' +
        turno;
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