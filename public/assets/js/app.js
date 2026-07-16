function loadCandidat(candidatId) {
    const container = document.getElementById('profil-container-' + candidatId);
    const modalEl = document.getElementById('profilModal' + candidatId);

    if (!container.dataset.loaded) {
        axios.get('/candidats/' + candidatId)
            .then(res => {
                container.innerHTML = res.data;
                container.dataset.loaded = "true";
                new bootstrap.Modal(modalEl).show();
            })
            .catch(err => {
                console.error(err);
                container.innerHTML = '<div class="alert alert-danger">Erreur chargement profil</div>';
                new bootstrap.Modal(modalEl).show();
            });
    } else {
        new bootstrap.Modal(modalEl).show();
    } 
}



// --- UTILITIES ---
// récupère les valeurs sélectionnées d'un multi-select
function getMultiSelectValues(selectEl) {
    const vals = [];
    if (!selectEl) return vals;
    for (let i = 0; i < selectEl.options.length; i++) {
        const opt = selectEl.options[i];
        if (opt.selected) vals.push(opt.value);
    }
    return vals;
}

// --- COMPETENCES TAGS ---
let selectedCompetences = [];

function getCompetencesForFilter() {
    return selectedCompetences.join(',');
}



function addCompetenceTag() {
    const select = document.getElementById('filter-competences-select');
    if (!select) return;
    const value = select.value;
    if (!value || selectedCompetences.includes(value)) return;
    selectedCompetences.push(value);
    renderCompetenceTags();
}

function removeCompetenceTag(value) {
    selectedCompetences = selectedCompetences.filter(v => v !== value);
    renderCompetenceTags();
}

function renderCompetenceTags() {
    const container = document.getElementById('filter-competences-tags');
    if (!container) return;
    container.innerHTML = '';
    selectedCompetences.forEach(v => {
        const option = document.querySelector('#filter-competences-select option[value="' + v + '"]');
        const text = option ? option.text : v;
        const div = document.createElement('div');
        div.className = 'badge bg-secondary d-flex align-items-center gap-1';
        div.innerHTML = `${text} <span style="cursor:pointer;" onclick="removeCompetenceTag('${v}')">&times;</span>`;
        container.appendChild(div);
    });
}

// --- QUALIFICATION BUTTONS ---
let currentQualifie = null; // null = tous, true = qualifié, false = non qualifié

function selectQualifie(value) {
    currentQualifie = value;
    updateQualifieButtons();
}

function updateQualifieButtons() {
    const btnTous = document.querySelector('button[data-qualifie="null"]');
    const btnQual = document.querySelector('button[data-qualifie="1"]');
    const btnNon = document.querySelector('button[data-qualifie="0"]');
    if (btnTous) btnTous.classList.toggle('active', currentQualifie === null);
    if (btnQual) btnQual.classList.toggle('active', currentQualifie === true);
    if (btnNon) btnNon.classList.toggle('active', currentQualifie === false);
}

// --- FILTRAGE ET RECHARGE CANDIDATS ---
function applyFilters(testId) {
    const diplomeSelect = document.getElementById('filter-diplome');
    const minexpInput = document.getElementById('filter-minexp');
    const comps = getCompetencesForFilter();

    const params = [];
    if (currentQualifie !== undefined && currentQualifie !== null) params.push('qualifie=' + currentQualifie);
    if (diplomeSelect?.value) params.push('diplome=' + encodeURIComponent(diplomeSelect.value));
    if (minexpInput?.value) params.push('minexp=' + encodeURIComponent(minexpInput.value));
    if (comps) params.push('competences=' + encodeURIComponent(comps));

    const url = '/tests/' + testId + '/candidats?' + params.join('&');
    console.log('Loading candidats with URL:', url);
    axios.get(url)
        .then(res => {
            const container = document.getElementById('candidats-container');
            container.innerHTML = res.data;

            // Maintien visuel des filtres
            if (diplomeSelect) diplomeSelect.value = diplomeSelect.value;
            if (minexpInput) minexpInput.value = minexpInput.value;
            renderCompetenceTags();
            updateQualifieButtons();
        })
        .catch(err => {
            console.error(err);
            document.getElementById('candidats-container').innerHTML = '<div class="alert alert-danger">Erreur lors de l\'application du filtre</div>';
        });
}

function loadCandidats(testId) {
    applyFilters(testId);
}


// --- DYNAMIQUE SELECT COMPETENCE ---
function addCompetenceFilter() {
    const container = document.getElementById('competences-filters-container');
    if (!container) return;
    const firstSelect = container.querySelector('select');
    if (!firstSelect) return;
    const newSelect = firstSelect.cloneNode(true);
    newSelect.selectedIndex = -1;
    container.appendChild(newSelect);
}

// --- RESET FILTRES ---
function resetFilters() {
    const diplomeSelect = document.getElementById('filter-diplome');
    const minexpInput = document.getElementById('filter-minexp');

    if (diplomeSelect) diplomeSelect.value = '';
    if (minexpInput) minexpInput.value = '';

    selectedCompetences = [];
    renderCompetenceTags();

    currentQualifie = null;
    updateQualifieButtons();

    const testId = document.getElementById('candidats-container')?.dataset.testId;
    if (testId) loadCandidats(testId);
}

// --- ENTER SUBMIT FILTER ---
document.addEventListener('DOMContentLoaded', () => {
    const inputs = document.querySelectorAll('#filter-diplome, #filter-minexp, #filter-competences-select');
    inputs.forEach(input => {
        input.addEventListener('keypress', e => {
            if (e.key === 'Enter') {
                const testId = document.getElementById('candidats-container')?.dataset.testId;
                if (testId) applyFilters(testId);
            }
        });
    });
});

document.getElementById('filterForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('/api/final-profils?' + new URLSearchParams(formData), {
        method: 'GET'
    })
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(p => {
                html += `
              <div class="col-12 col-sm-6 col-md-4">
                <div class="card shadow-sm h-100 text-center" style="cursor:pointer;" 
                     data-bs-toggle="modal" data-bs-target="#profilModal${p.id}">
                    <img src="${p.photo ?? '/assets/img/logo.png'}" 
                         class="card-img-top rounded-circle mx-auto mt-3" 
                         style="width:100px;height:100px;object-fit:cover;" alt="photo">
                    <div class="card-body">
                        <h6 class="card-title mb-1">${p.nom} ${p.prenom}</h6>
                        <p class="small text-muted mb-2">${p.email ?? ''}</p>
                        <span class="badge bg-primary">Note: ${parseFloat(p.note_general).toFixed(2)}</span>
                    </div>
                </div>
              </div>
            `;
            });
            document.getElementById('profilsContainer').innerHTML = '<div class="row g-3">' + html + '</div>';
        });
});
