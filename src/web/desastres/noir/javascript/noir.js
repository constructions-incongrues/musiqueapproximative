Desastres.register("noir", function (scene) {
  console.log("[desastres/noir] Loaded");

  let contentDiv = document.querySelector(".content");
  if (!contentDiv) {
    return;
  }

  let newDiv = document.createElement("div");
  newDiv.className = "noir";
  scene.append(contentDiv, newDiv);

  console.log("[desastres/noir] Dark overlay created and added to .content");

  let body = document.querySelector("body");

  // let newDiv2 = document.createElement('div');
  // newDiv2.className = 'overlay-hue';
  // body.appendChild(newDiv2);
});
