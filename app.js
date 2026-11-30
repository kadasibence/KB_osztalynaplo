const classSelect = document.querySelector('#classSelect');
const contentDiv = document.querySelector('#content');
const gradesDiv = document.querySelector('#grades');
const btnAll = document.querySelector('#btn-all');

classSelect.addEventListener('change', () => {
    const selectedClass = classSelect.value;
    gradesDiv.innerHTML = '';

    if (!selectedClass) {
        contentDiv.innerHTML = '';
        return;
    }

    fetch(`ajax.php?action=get_class&class=${encodeURIComponent(selectedClass)}`)
        .then(response => response.text())
        .then(html => {
            contentDiv.innerHTML = html;
        });
});

btnAll.addEventListener('click', () => {
    gradesDiv.innerHTML = '';
    fetch('ajax.php?action=get_all')
        .then(response => response.text())
        .then(html => {
            contentDiv.innerHTML = html;
        });
});

contentDiv.addEventListener('click', (e) => {
    const link = e.target.closest('.student');
    if (!link) {
        return;
    }
    e.preventDefault();

    const className = link.dataset.class;
    const id = link.dataset.id;

    fetch(`ajax.php?action=get_student&class=${encodeURIComponent(className)}&id=${encodeURIComponent(id)}`)
        .then(response => response.text())
        .then(html => {
            gradesDiv.innerHTML = html;
        });
});