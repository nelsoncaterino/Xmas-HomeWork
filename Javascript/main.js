// const ecran = document.querySelector("ecran");
// const chiffres = document.querySelectorAll(".grid-numbers, .grid-numbers-zero");
// const operateurs = document.querySelectorAll(".grid-operateurs");

// chiffres.forEach((bouton) => {
//   bouton.addEventListener("click", () => {
//     const valeur = bouton.textContent;

//     if (ecran.textContent === "0" | ecran.textContent === "") {
//       ecran.textContent += valeur;
//     } else {
//       ecran.textContent += valeur;
//     }
//   });
// });

// operateurs.forEach((bouton) => {
//   bouton.addEventListener("click", () => {
//     const op = bouton.textContent;

//     if(op === "=") return;
//     if(ecran.textContent === "") return;

//     const dernierCaractere = ecran.textContent.slice(-1);

//     if (["+", "-", "x", "÷"].includes(dernierCaractere)) {
//       ecran.textContent = ecran.textContent.slice(0, -1) + op;
//     } else {
//       ecran.textContent += op;
//     }
//   });
// });
