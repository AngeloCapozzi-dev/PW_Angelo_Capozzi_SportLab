document.addEventListener('DOMContentLoaded', function() {
    const eventiContainer = document.getElementById('eventi-container');
    
    // Carica gli eventi dal server
    fetch('api/get_eventi.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayEventi(data.data);
            } else {
                console.error('Errore nel caricamento degli eventi:', data.error);
            }
        })
        .catch(error => {
            console.error('Errore nella richiesta:', error);
        });
});

function displayEventi(eventi) {
    const eventiContainer = document.getElementById('eventi-container');
    eventiContainer.innerHTML = '';

    eventi.forEach(evento => {
        const eventoCard = document.createElement('div');
        eventoCard.className = 'evento-card';
        eventoCard.innerHTML = `
            <h3>${evento.nome}</h3>
            <p class="descrizione">${evento.descrizione}</p>
            <div class="evento-info">
                <p><i class="fas fa-calendar"></i> Data: ${evento.data}</p>
                <p><i class="fas fa-clock"></i> Orario: ${evento.ora_inizio} - ${evento.ora_fine}</p>
                <p><i class="fas fa-user"></i> Istruttore: ${evento.istruttore}</p>
                <p><i class="fas fa-map-marker-alt"></i> Spazio: ${evento.spazio}</p>
                <p><i class="fas fa-euro-sign"></i> Costo: ${evento.costo}</p>
            </div>
            <a href="eventi.php?id=${evento.id}" class="btn btn-primary">Partecipa</a>
        `;
        eventiContainer.appendChild(eventoCard);
    });
} 