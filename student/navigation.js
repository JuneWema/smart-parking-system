const metersPerPixel = 0.5;  
const speed = 5.0;           
const entryX = 85;          
const entryY = 195;
const laneY = 100;           
const routeLaneY = laneY + 275;  
const bayStopY = 300;        
const firstBayX = 190;      
const bayWidth = 130;


const bays = [
  { name: "P1", status: "available" },
  { name: "P2", status: "occupied" },
  { name: "P3", status: "booked" },
  { name: "P4", status: "available" },
  { name: "P5", status: "occupied" }
];

const colors = { available: "#1fa463", booked: "#2f6fdb", occupied: "#d6402f" };
const labels = { available: "Available", booked: "Booked", occupied: "Occupied" };


let selected = 0;  

const routeLine = document.getElementById("route");
const slotsGroup = document.getElementById("slots");
const stepsList = document.getElementById("steps");
const titleBox = document.getElementById("title");
const badgeBox = document.getElementById("badge");
const distBox = document.getElementById("dist");
const timeBox = document.getElementById("time");
const noteBox = document.getElementById("note");


function getBayCenter(index) {
  return firstBayX + bayWidth * index + bayWidth / 2;
  //For example: P1 which is index 0 = 190 + 0 + 65 = 255.
  //For example: P2 which is index 1 = 190 + 130 + 65 = 385.
  //This equation basically helps find the horizontal centre of the parking space.
}


function formatDistance(meters) {
  return Math.round(meters) + " m";
  //Rounds the total distance to a whole number and then it adds m to mean meters.
}


function formatTime(seconds) {
 
  seconds = Math.round(seconds / 5) * 5;
  if (seconds < 5) {
    seconds = 5;
    //Rounds to the nearest 5 seconds and this will definately not show disatance less than 5 seconds.
  }

  if (seconds < 60) {
    return seconds + " sec";
    //Under 60 seconds only shows seconds
  }

  const minutes = Math.floor(seconds / 60);
  const rest = seconds % 60;
  // For example, It can shows "2 min" if there's no remainder, otherwise "1 min 10 sec".
  if (rest === 0) {
    return minutes + " min";
  }
  return minutes + " min " + rest + " sec";
}

function drawBays() {
  let html = "";

  for (let i = 0; i < bays.length; i++) {
    const x = firstBayX + bayWidth * i;
    const center = getBayCenter(i);
    const color = colors[bays[i].status];

    
    let cssClass = "slot";
    if (i === selected) {
      cssClass = "slot sel";
    }

    html += `<g class="${cssClass}" data-index="${i}">`;
    html += `<rect x="${x + 4}" y="160" width="${bayWidth - 8}" height="190" rx="4"
              fill="${color}" fill-opacity="0.38" stroke="${color}"></rect>`;
    html += `<text x="${center}" y="262" text-anchor="middle">${bays[i].name}</text>`;
    html += `<text class="st" x="${center}" y="288" text-anchor="middle">${labels[bays[i].status]}</text>`;
    html += `</g>`;
  }

  slotsGroup.innerHTML = html;

  const groups = slotsGroup.getElementsByClassName("slot");
  for (let j = 0; j < groups.length; j++) {
    groups[j].addEventListener("click", function () {
      const index = Number(this.getAttribute("data-index"));
      selectBay(index);
    });
  }
}


function selectBay(index) {
 
  if (isNaN(index) || index < 0 || index >= bays.length) {
    return;
  }
  selected = index;
  showRoute();
}

function buildSteps(bay, index) {
  const center = getBayCenter(index);
  const passed = index;                 
  const upPx = entryY - laneY;           
  const acrossPx = center - entryX;      
  const intoBayPx = bayStopY - laneY;    

  const steps = [];

  
  steps.push({
    text: "Drive through the ENTRY gate and head up to the main lane.",
    pixels: upPx
  });

  
  if (passed > 0) {
    let word = "bays";
    if (passed === 1) {
      word = "bay";
    }
    steps.push({
      text: `Turn right and continue straight past ${passed} ${word}.`,
      pixels: acrossPx - bayWidth / 2
    });
    steps.push({
      text: `Turn right at ${bay.name} and drive into the bay.`,
      pixels: bayWidth / 2 + intoBayPx
    });
  } else {
    steps.push({
      text: "Turn right and drive to the first bay.",
      pixels: acrossPx
    });
    steps.push({
      text: `Turn right at ${bay.name} and drive into the bay.`,
      pixels: intoBayPx
    });
  }

  
  if (bay.status === "occupied") {
    steps.push({ text: `${bay.name} is taken. Please choose another bay.`, pixels: 0 });
  } else if (bay.status === "booked") {
    steps.push({ text: `${bay.name} is reserved. Park only if it is your booking.`, pixels: 0 });
  } else {
    steps.push({ text: `Park in ${bay.name}. You have arrived.`, pixels: 0 });
  }

  return steps;
}

function showRoute() {
  drawBays();

  const bay = bays[selected];
  const color = colors[bay.status];
  const center = getBayCenter(selected);

  const path = `M${entryX} ${entryY} V${routeLaneY} H${center} V${bayStopY}`;
  routeLine.setAttribute("d", path);
  routeLine.style.stroke = color;

  
  const steps = buildSteps(bay, selected);
  let totalPixels = 0;
  let listHtml = "";

  for (let i = 0; i < steps.length; i++) {
    totalPixels = totalPixels + steps[i].pixels;

    
    let distanceText = "";
    if (steps[i].pixels > 0) {
      distanceText = formatDistance(steps[i].pixels * metersPerPixel);
    }

    listHtml += `<li><span>${i + 1}. ${steps[i].text}</span><small>${distanceText}</small></li>`;
  }
  stepsList.innerHTML = listHtml;

  const meters = totalPixels * metersPerPixel;
  titleBox.textContent = "Route to " + bay.name;
  distBox.textContent = formatDistance(meters);
  timeBox.textContent = formatTime(meters / speed);

  
  badgeBox.textContent = labels[bay.status];
  badgeBox.style.background = color;
  if (bay.status === "booked") {
    badgeBox.style.color = "#1c1f23";
  } else {
    badgeBox.style.color = "#fff";
  }

  if (bay.status === "available") {
    noteBox.textContent = "Green route: this bay is free.";
  } else if (bay.status === "booked") {
    noteBox.textContent = "Blue route: this bay is booked by someone else.";
  } else {
    noteBox.textContent = "Red route: this bay is occupied right now.";
  }
  noteBox.style.borderLeft = "5px solid " + color;
}

if (slotsGroup && routeLine && stepsList) {
  showRoute();
} else {
  console.error("staffNavigation.js: some ids are missing in staffNavigation.html");
}
