import Swal from "sweetalert2";

export const businessCategories = [
  "Grandes Empresas",
  "PYMES",
  "Microemprendimientos",
  "ONGs - Fundaciones Empresarias / Miembros de redes globales",
  "ONGs - Otras",
  "Sector Público",
  "Proyectos Mixtos",
  "Reporte de Sostenibilidad - Aplica a organizaciones que reporten hace 3 años máximo (o 4 años si el reporte fuese bienal)",
  "Innovación en Reporte de Sostenibilidad - Aplica a organizaciones que reporten desde hace más de 3 años",
  "Reporte Integrado",
];

export const ADMIN_ROLE = 0;
export const JUDGE_ROLE = 1;
export const AUDITOR_ROLE = 2;

export const INTEGRADO = "3491";
export const SOSTENIBILIDAD = "3458";
export const INNOVACION = "2784";
export const GRUPO_UNO = "2939";
export const GRUPO_DOS = "2899";

export const TIMEOUT = 5000;

export const showMessage = (text, icon) => {
  Swal.fire({
    title: text,
    icon: icon,
  });
};

export const validateScore = (score) => {
  const MIN_PUNTAJE = 0;
  const MAX_PUNTAJE = 25;

  return score >= MIN_PUNTAJE && score <= MAX_PUNTAJE;
};
export const validateMentionScore = (score) => {
  const MIN_PUNTAJE_MENCION = 1;
  const MAX_PUNTAJE_MENCION = 10;

  return score >= MIN_PUNTAJE_MENCION && score <= MAX_PUNTAJE_MENCION;
};

export const clearText = (e) => {
  const { value } = e.target;

  const regexNumeros = /^\d*$/;

  if (!regexNumeros.test(value)) {
    e.target.value = value.replace(/[^\d]/g, "");
  }
};

export const isClosed = (role, parcial) => {
  return role == AUDITOR_ROLE || !parcial;
};

export const isWebsite = (text) => {
  const websiteRegex =
    /^(https?:\/\/)?([a-zA-Z0-9.-]+)\.([a-zA-Z]{2,})(:[0-9]{2,5})?(\/[a-zA-Z0-9\/?#=&_.-]*)?$/;

  return websiteRegex.test(text);
};

export const isEmail = (text) => {
  const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;

  return emailRegex.test(text);
};

export const formatData = (data) => {
  const regex = /"\d+":/g;
  const objectsArray = data.split(regex);
  objectsArray.shift();

  const results = [];
  objectsArray.map((o, i) => {
    let formatString = JSON.parse(o.slice(0, -1));
    results.push({
      idx: i,
      name: formatString.name,
      value: formatString.value,
    });
  });

  return results;
};

export const redirectToEval = (formId, attId, id) => {
  let res = "";

  switch (formId) {
    case INTEGRADO:
      res = `/integrado/${attId}`;
      break;
    case SOSTENIBILIDAD:
      res = `/sostenibilidad/${attId}`;
      break;
    case INNOVACION:
      res = `/innovacion/${attId}`;
      break;
    case GRUPO_UNO:
    case GRUPO_DOS:
      res = `/formulario/${id}`;
      break;
    default:
      res = "/error ";
  }

  return res;
};

export function shortText(texto) {
  const longitudMaxima = 50;
  if (texto.length <= longitudMaxima) {
    return texto;
  }

  const textoAcortado = texto.slice(0, longitudMaxima - 3) + "...";
  return textoAcortado;
}
