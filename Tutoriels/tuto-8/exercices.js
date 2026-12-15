 function calculerSurface (longueur, largeur) {
    return longueur * largeur;
}
 function estGrand(surface) {
    return surface >= 100;
}
let surfacePiece= calculerSurface (12, 10);
let grandPiece  =estGrand(surfacePiece);
  
console.log("surface calculée : " + surfacePiece + " m²" );
console.log("Grand pièce : " + surfacePiece  );
console.log("Grande pièce :"  + grandPiece );



