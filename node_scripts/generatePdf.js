const PDFDocument = require('pdfkit');
const fs = require('fs');
const path = require('path');

async function generatePdf(outputPath,name, surname, titre,structure) {
    return new Promise((resolve, reject) => {
        const doc = new PDFDocument({
            size: 'A4', // Définir la taille à A3
            layout: 'paysage', // Ou 'landscape' selon vos besoins
            margin: 0
        });




        doc.pipe(fs.createWriteStream(outputPath));

        // Ajouter une image de fond
        doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/ELEPHANT-TRANSPARENT.png'), 0, 0, { fit: [doc.page.width, doc.page.height] });

        // Ajouter la bande orange le long du côté gauche
        doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/BANDE-ORANGE-.png'), -360, 0, { height: doc.page.height });

        // Ajouter un autre logo
        doc.image(path.join(__dirname, '../public/assets/img/logo1.png'), 45, 330, { height: 80 });

        // Ajouter les autres images
        doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-COCAN-.png'), 100, 10, { height:150,width: 150 });
        doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-AMOIRIE-CIV.png'), doc.page.width - 130, 10, {height:100, width: 150 });
        const pageWidth = doc.page.width;
        const pageHeight = doc.page.height;
        // Ajouter le texte
        doc.font('Times-Bold').
        fontSize(35)
           .fillColor('#F46B02')
           .text('Attestation de reconnaissance ',60, pageHeight/2 - 130, { align: 'center' });

        doc.fontSize(24)
           .fillColor('black')
           .text('Cette attestation est délivrée à M./Mme/Mlle', { align: 'center', margin: [0, 20, 0, 20] });

        doc.fontSize(50)
           .fillColor('black')
           .text(`${name} ${surname}`,60, pageHeight/2 - 50 , { align: 'center', margin: [0, 20, 0, 20] });

        doc.moveDown()
           .lineWidth(3)
           .strokeColor('rgb(186, 182, 182)')
           .moveTo(180, doc.y-50)
        .lineTo(doc.page.width - 150, doc.y-50)
           .stroke();

        doc.fontSize(24)
           .text('Pour ses efforts louables et sa contribution précieuse', { align: 'center', margin: [0, 20, 0, 20] })
           .text(`à la mission  ${titre} ` , { align: 'center', margin: [0, 10, 0, 20] })
           .text(`pour la structure  ${structure} `, { align: 'center', margin: [0, 10, 0, 20] });

           doc.fontSize(12)
           .text("Signé életroniquement par le DG de l'OSCN",500,  doc.page.height-130 , { align: 'center', margin: [0, 20, 0, 20] })


           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-AEJ.png'),60, doc.page.height-100, {height:70, width: 70 });
           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-AFD.png'), 130,  doc.page.height-100, {height:70, width: 70 });
           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-BCPE.png'),200, doc.page.height-100, {height:70, width: 70 });
           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-LEGACY.png'), 260, doc.page.height-100, {height:70, width: 70 });

           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-OIT.png'),320, doc.page.height-100, {height:70, width: 70 });
           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-PORTEO.png'),380, doc.page.height-100, {height:70, width: 70 });
           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-PROTECTION-FROM-SEXUAL.png'), 440 , doc.page.height-100, {height:70, width: 70 });
          doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-UNICEF.png'), 500, doc.page.height-100, {height:70, width: 70 });
           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-VOLONTAIRES-ONU.png'),560, doc.page.height-100, {height:70, width: 70 });
          doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-UNFPA.png'),640, doc.page.height-100 , {height:70, width: 70 });
           doc.image(path.join(__dirname, '../public/assets/img/attestationbenevole/LOGO-YOMA.png'), 700,doc.page.height-100, {height:70, width: 70 });


        doc.end();

        doc.on('end', () => {
            console.log('PDF created successfully.');
            resolve();
        });

        doc.on('error', (err) => {
            console.error('Error creating PDF:', err);
            reject(err);
        });
    });
}

const name = process.argv[3] || 'Nom';
const surname = process.argv[4] || 'Prénom';
const titre = process.argv[5] || 'titre';

const structure = process.argv[6] || 'structure';

// Obtenir le chemin de sortie du PDF depuis les arguments de la ligne de commande
const outputPath = process.argv[2] || path.join(__dirname, 'certificat.pdf');
generatePdf(outputPath, name, surname,titre,structure).catch((err) => {
    console.error('Failed to create PDF:', err);
});
