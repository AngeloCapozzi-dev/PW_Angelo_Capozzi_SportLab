document.addEventListener('DOMContentLoaded', function() {
    const corsiContainer = document.getElementById('corsi-container');
    
    // Carica i corsi dal server
    fetch('api/get_corsi.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayCorsi(data.data);
            } else {
                console.error('Errore nel caricamento dei corsi:', data.error);
            }
        })
        .catch(error => {
            console.error('Errore nella richiesta:', error);
        });
});

function displayCorsi(corsi) {
    const corsiContainer = document.getElementById('corsi-container');
    corsiContainer.innerHTML = '';

    corsi.forEach(corso => {
        const corsoCard = document.createElement('div');
        corsoCard.className = 'corso-card';
        corsoCard.innerHTML = `
            <h3>${corso.nome}</h3>
            <p class="descrizione">${corso.descrizione}</p>
            <div class="corso-info">
                <p><i class="fas fa-user"></i> Istruttore: ${corso.istruttore}</p>
                <p><i class="fas fa-calendar"></i> Inizio: ${corso.data_inizio}</p>
                <p><i class="fas fa-euro-sign"></i> Costo: ${corso.costo}</p>
            </div>
            <a href="corsi.php?id=${corso.id}" class="btn btn-primary">Scopri di più</a>
        `;
        corsiContainer.appendChild(corsoCard);
    });
} 