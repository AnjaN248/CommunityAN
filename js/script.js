async function caricaCSV(url) {
  const response = await fetch(url);
  const testo = await response.text();
  return testo;
}

function parseCSV(testo) {
  const righe = testo.trim().split("\n");
  return righe.map(riga => riga.split(","));
}

function creaTabella(dati) {
  const tabella = document.createElement("table");

  dati.forEach((riga, indice) => {
    const tr = document.createElement("tr");

    riga.forEach((valore, i) => {
      let cella;

      if (indice === 0) {
        cella = document.createElement("th");
        cella.textContent = valore;
      } else {
        if (i === riga.length - 1) {
          cella = document.createElement("td");
          const lista = document.createElement("ul");
          valore.split(";").forEach(ingrediente => {
            const li = document.createElement("li");
            li.textContent = ingrediente.trim();
            lista.appendChild(li);
          });
          cella.appendChild(lista);
        } else {
          cella = document.createElement("td");
          cella.textContent = valore;
        }
      }

      tr.appendChild(cella);
    });

    tabella.appendChild(tr);
  });

  return tabella;
}

async function main() {
  const csv = await caricaCSV("../dati.csv"); 
  const dati = parseCSV(csv);
  const tabella = creaTabella(dati);
  document.getElementById("tabella").appendChild(tabella);
}

main();
