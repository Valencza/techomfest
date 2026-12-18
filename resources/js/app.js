require("./bootstrap");

require("@tensorflow/tfjs-backend-webgl");
require("@tensorflow/tfjs-backend-wasm");

import * as faceapi from "@vladmandic/face-api/dist/face-api.esm-nobundle.js";
import * as tf from "@tensorflow/tfjs";
import { createIcons, icons } from "lucide";

window.tf = tf;
window.faceapi = faceapi;

document.addEventListener("DOMContentLoaded", function () {
    createIcons({ icons });
});