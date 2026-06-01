/*fetch('glazba.csv')
        .then(res => res.text())
        .then(csv => {
        const rezultat = Papa.parse(csv, {
            header: true,
            skipEmptyLines: true
        });
    });

const pjesme = rezultat.data.map(pjesma => ({
    ID: Number(pjesma.ID),
    Title: pjesma.Naslov,
    Author: pjesma.Izvodac,
    Genre: pjesma.Zanr,
    BPM: Number(pjesma.BPM),
    Year: Number(pjesma.Godina),
    Popularity: Number(pjesma.Popularnost),
    Mood: pjesma.Raspolozenje
}));    


const svePjesme = filmovi.slice(0, 30);
prikaziTablicu(svePjesme);

*/
function prikaziTablicu(svePjesme) {
const tbody = document.querySelector('#pjesme-tablica tbody');
tbody.innerHTML = ' '; // ocisti ako postoji
for (const pjesma of svePjesme) {
    const row = document.createElement('tr');
    row.innerHTML = `
    <td>${pjesma.ID}</td>
    <td>${pjesma.Title}</td>
    <td>${pjesma.Author}</td>
    <td>${pjesma.Genre}</td>
    <td>${pjesma.BPM}</td>
    <td>${pjesma.Year}</td>
    <td>${pjesma.Popularity}</td>
    <td>${pjesma.Mood}</td>
    `;
    tbody.appendChild(row);
    }
} 

let svePjesme = [];

fetch('glazba.csv')
  .then(res => res.text())
  .then(csv => {
    const rezultat = Papa.parse(csv, {
      header: true,
      skipEmptyLines: true
    });

    svePjesme = rezultat.data.map(pjesma => ({
      ID: Number(pjesma.ID),
      Title: pjesma.Naslov,
      Author: pjesma.Izvodac,
      Genre: pjesma.Zanr,
      BPM: Number(pjesma.BPM),
      Year: Number(pjesma.Godina),
      Popularity: Number(pjesma.Popularnost),
      Mood: pjesma.Raspolozenje
    }));

    prikaziTablicu(svePjesme);
  })
  .catch(err => {
    console.error('Greška pri dohvaćanju CSV-a:', err);

    prikaziFiltriranePjesme(svePjesme);
  });






document.addEventListener('DOMContentLoaded', () => {
  document
    .getElementById('primijeni-filtere')
    .addEventListener('click', filtriraj);

  const slider = document.getElementById('filter-rating');
  const prikaz = document.getElementById('rating-value');

  slider.addEventListener('input', () => {
    prikaz.textContent = Number(slider.value).toFixed(1);
  });
});

function filtriraj() {
  const zanr = document.getElementById('filter-genre').value.trim().toLowerCase();
  const godinaOd = parseInt(document.getElementById('filter-year').value);
  const rating = parseFloat(document.getElementById('filter-rating').value);

  const filtriranePjesme = svePjesme.filter(pjesma => {
    const odgovaraZanr = zanr === '' || pjesma.Genre.toLowerCase() === zanr;
    const odgovaraGodina = isNaN(godinaOd) || pjesma.Year >= godinaOd;
    const odgovaraRating = pjesma.Popularity <= rating;

    return odgovaraZanr && odgovaraGodina && odgovaraRating;
  });

  prikaziFiltriranePjesme(filtriranePjesme);
}

function prikaziFiltriranePjesme(pjesme) {
  const tbody = document.querySelector('#filtriranje-tablica tbody');
  tbody.innerHTML = '';

  if (pjesme.length === 0) {
    tbody.innerHTML = '<tr><td colspan="9">Nema pjesama za odabrane filtre.</td></tr>';
    return;
  }

  for (const pjesma of pjesme) {
    const row = document.createElement('tr');

    row.innerHTML = `
      <td>${pjesma.ID}</td>
      <td>${pjesma.Title}</td>
      <td>${pjesma.Author}</td>
      <td>${pjesma.Genre}</td>
      <td>${pjesma.BPM}</td>
      <td>${pjesma.Year}</td>
      <td>${pjesma.Popularity}</td>
      <td>${pjesma.Mood}</td>
      <td><button class="dodaj-playlistu">Dodaj u playlistu</button></td>
    `;

    row.querySelector('.dodaj-playlistu').addEventListener('click', () => {
      dodajUPlaylistu(pjesma);
    });

    tbody.appendChild(row);
  }
}


let playlista = [];

function dodajUPlaylistu(pjesma) {
  const vecPostoji = playlista.some(p => p.ID === pjesma.ID);

  if (!vecPostoji) {
    playlista.push(pjesma);
    osvjeziPlaylistu();
  } else {
    alert("Pjesma je već u playlisti!");
  }
}

function osvjeziPlaylistu() {
  const lista = document.getElementById('lista-playliste');
  lista.innerHTML = '';

  playlista.forEach((pjesma, index) => {
    const li = document.createElement('li');

    li.innerHTML = `
      ${pjesma.Title} - ${pjesma.Author}
      <button class="ukloni-pjesmu">Ukloni</button>
    `;

    li.querySelector('.ukloni-pjesmu').addEventListener('click', () => {
      ukloniIzPlayliste(index);
    });

    lista.appendChild(li);
  });
}

function ukloniIzPlayliste(index) {
  playlista.splice(index, 1);
  osvjeziPlaylistu();
}

document.getElementById('potvrdi-playlistu').addEventListener('click', () => {
  if (playlista.length === 0) {
    alert("Playlista je prazna!");
  } else {
    alert(`Playlista uspješno spremljena! Broj pjesama: ${playlista.length}`);
    playlista = [];
    osvjeziPlaylistu();
  }
});