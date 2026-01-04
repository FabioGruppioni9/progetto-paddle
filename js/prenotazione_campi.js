function mostraTurni(data) {
            document.getElementById('modalTurni').style.display = 'block';
            
            const dataObj = new Date(data);
            const dataFormattata = dataObj.toLocaleDateString('it-IT', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            
            document.getElementById('dataSelezionata').textContent = dataFormattata;
            document.getElementById('dataInput').value = data;
        }

        function chiudiModal() {
            document.getElementById('modalTurni').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalTurni');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }