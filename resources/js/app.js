require("./bootstrap");

window.faceapi = require("face-api.js");
window.tf = require("@tensorflow/tfjs");

import { createIcons, icons } from "lucide";

document.addEventListener("DOMContentLoaded", function () {
    createIcons({ icons });
});
