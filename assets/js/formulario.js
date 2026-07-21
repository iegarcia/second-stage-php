const MAX_PUNTAJE = 25;
const MIN_MENCION = 1;
const MAX_MENCION = 10;

const mentionFields = [
  "mencion_diversidad_puntaje",
  "mencion_clima_puntaje",
  "mencion_ia_puntaje",
];

function clearText(value, e) {
  const regexNumeros = /^\d*$/;
  if (regexNumeros.test(value) && e.target.value !== "") {
    e.target.value = value.replace(/[^\d]/g, "");
  } else {
    e.target.value = "";
    showInlineError(e.target, "Utilice solo valores numéricos");
  }
}

function validateScore(score) {
  return score >= 0 && score <= MAX_PUNTAJE;
}

function validateMentionScore(score) {
  return score >= MIN_MENCION && score <= MAX_MENCION;
}

function showInlineError(input, msg) {
  let span = input.parentNode.querySelector(".puntaje-error");
  if (!span) {
    span = document.createElement("span");
    span.className = "puntaje-error text-danger small d-block mt-1";
    input.parentNode.appendChild(span);
  }
  span.textContent = msg;
  setTimeout(function () {
    if (span.textContent === msg) {
      span.textContent = "";
    }
  }, 3000);
}

function handlerInput(e) {
  const name = e.target.name;
  const value = e.target.value;
  const data = e.data;

  clearText(value === "" ? data : value, e);
  if (!value) return;

  if (mentionFields.indexOf(name) !== -1) {
    if (!validateMentionScore(value)) {
      showInlineError(e.target, "Utilice escala del 1 al 10");
      e.target.value = "";
    }
  } else {
    if (!validateScore(value)) {
      showInlineError(e.target, "El puntaje maximo es de 25");
      e.target.value = "";
    }
  }
}

function guardarParcial(formId) {
  document.getElementById("guardaParcial").value = "1";
  document.getElementById(formId).requestSubmit();
}
