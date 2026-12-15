
function calculerSomme(tableau) {
    let somme = 0;

    for (let i = 0; i < tableau.length; i++) {
        somme += tableau[i];
    }

    return somme;
}

function moyenneTableau(tableau) {
    let somme = calculerSomme(tableau);

    return somme / tableau.length;
}

function max(table) {
    let maxi = table[0];

    for (let i = 1; i < table.length; i++) {
        if (table[i] > maxi) {
            maxi = table[i];
        }
    }

    return maxi;
}

let nombres = [10, 20, 5, 40];

console.log(calculerSomme(nombres)); 
console.log(moyenneTableau(nombres)); 
console.log(max(nombres)); 
