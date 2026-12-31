Desastres.register("robot", function (scene) {
  console.log("[desastres/robot] Loaded");

  let robotLetter = document.querySelector("article h2");
  if (!robotLetter) {
    return;
  }
  let phrase = robotLetter.textContent;
  console.log("[desastres/robot] Found title:", phrase);

  // Un span autour de chaque lettre du mot "robot". Le titre reste du texte :
  // le repasser par innerHTML interpreterait le balisage qu'il contiendrait.
  robotLetter.textContent = "";
  phrase.split(/(robot)/i).forEach((part) => {
    if (part.toLowerCase() !== "robot") {
      robotLetter.append(part);
      return;
    }
    part.split("").forEach((character) => {
      const wrapper = document.createElement("span");
      wrapper.className = "letter-wrapper";
      const letter = document.createElement("span");
      letter.className = "letter";
      letter.textContent = character;
      wrapper.append(letter);
      robotLetter.append(wrapper);
    });
  });
  let lettersWrapper = document.querySelectorAll(".letter-wrapper");
  lettersWrapper.forEach((wrapper, index) => {
    wrapper.style.display = "inline-block";
    wrapper.style.overflow = "hidden";
    // wrapper.style.border = '2px solid black';
    // wrapper.style.boxShadow = 'inset 0px 1px 7px rgb(0, 0, 0)';
    // wrapper.style.backgroundColor = '#29f23f';
  });
  let letters = document.querySelectorAll("h2 .letter");
  console.log("[desastres/robot] Wrapped", letters.length, "letters");

  {
    console.log("[desastres/robot] Starting 3D animations");
    for (let i = 0; i < letters.length; i += 2) {
      letters[i].style.display = "block";
      letters[i].animate(
        [
          {
            transform:
              "translateX(-10px) perspective(40cm) rotateX(0deg) rotateY(-60deg)",
            opacity: 1,
          },
          {
            transform:
              "translateX(20px) perspective(40cm) rotateX(0deg) rotateY(60deg)",
            opacity: 1,
          },
          {
            transform:
              "translateX(30px) perspective(40cm) rotateX(0deg) rotateY(60deg)",
            opacity: 0,
          },
          {
            transform:
              "translateX(-10px) perspective(40cm) rotateX(0deg) rotateY(-60deg)",
            opacity: 0,
          },
        ],
        {
          duration: 5000,
          iterations: Infinity,

          direction: "normal",
        },
      );
    }

    for (let i = 1; i < letters.length; i += 2) {
      letters[i].style.display = "inline-block";
      letters[i].style.transform =
        "translateY(-50px) perspective(40cm) rotateX(-60deg) rotateY(0deg)";
      scene.after(2000, () => {
        letters[i].animate(
          [
            {
              transform:
                "translateY(-50px) perspective(40cm) rotateX(-60deg) rotateY(0deg)",
              opacity: 1,
            },
            {
              transform:
                "translateY(30px) perspective(40cm) rotateX(60deg) rotateY(0deg)",
              opacity: 1,
            },
            {
              transform:
                "translateY(50px) perspective(40cm) rotateX(-60deg) rotateY(0deg)",
              opacity: 0,
            },
            {
              transform:
                "translateY(-10px) perspective(40cm) rotateX(-60deg) rotateY(0deg)",
            },
            {
              transform: "translateY(0)",
              opacity: 0,
            },
          ],
          {
            duration: 5000,
            iterations: Infinity,
            direction: "normal",
          },
        );
      });
    }

    console.log("[desastres/robot] Animations started");
  }
});
