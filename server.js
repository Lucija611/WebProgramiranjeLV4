const express = require('express');
const path = require('path');
const fs = require('fs');

const app = express();
const PORT = process.env.PORT || 3000;

app.use(express.static(path.join(__dirname, 'public')));
app.set('view engine', 'ejs');
app.get('/', (req, res) => {
    res.sendFile(path.join(__dirname, 'public', 'index.html'));
});
app.get('/slike', (req, res) => {
    const folderPath = path.join(__dirname, 'public', 'images');
    const files = fs.readdirSync(folderPath);

const imageTitles = {
    'slika3.png': 'Franz Ferdinand',
    'slika4.jfif': 'Nirvana',
    'slika5.webp': 'Metallica',
    'slika6.webp': 'Oasis',
    'slika7.jfif': 'The White Stripes'
};

    const images = files
        .filter(file =>
            file.endsWith('.jpg') ||
            file.endsWith('.png') ||
            file.endsWith('.webp') ||
            file.endsWith('.jfif') ||
            file.endsWith('.avif')
        )
        .map((file, index) => ({
            url: `/images/${file}`,
            id: `slika${index + 1}`,
            title: imageTitles[file]
        }));

    res.render('slike', { images });
});

app.listen(PORT, () => {
    console.log(`Server radi na http://localhost:${PORT}`);
});