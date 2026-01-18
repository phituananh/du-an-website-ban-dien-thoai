<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
  </head>
  <style>
    .container {
      width: 1000px;
      align-items: center;
      margin: 0 auto;
      background: rgb(67, 187, 189);
      padding: 30px;

      border-radius: 20px;
    }
    .container h1 {
      text-align: center;
    }
    .container:hover {
      transition: 1s;
      border-radius: 40px;
      border: 5px solid black;
      color: white;
    }

    body,
    html {
      height: 100%;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #f0f0f0;
    }

    .eye {
      width: 150px;
      height: 150px;
      background-color: white;
      border-radius: 50%;
      border: 5px solid #4b3d3d;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 0 auto;
    }

    .pupil {
      width: 50px;
      height: 50px;
      background-color: #000000;
      border-radius: 50%;
      position: absolute;
      transition: transform 0.1s ease-out;
    }
  </style>
  <body>
    <div class="background">
      <div class="container">
        <form action="./login.php" method="post">
          <div class="eye">
            <div class="pupil"></div>
          </div>
          <h1>Đăng nhập quản trị</h1>
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label"
              >Tài khoản:</label
            >
            <input
              type="text"
              class="form-control"
              id="username"
              aria-describedby="emailHelp"
              name="username"
            />
          </div>
          <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label"
              >Mật khẩu:
            </label>
            <input
              type="password"
              class="form-control"
              id="password"
              name="password"
            />
          </div>
          <div class="mb-3 form-check">
            <input
              type="checkbox"
              class="form-check-input"
              id="exampleCheck1"
              required
            />
            <label class="form-check-label" for="exampleCheck1"
              >Tôi là Admin</label
            >
          </div>
          <button type="submit" class="btn btn-primary" name="dangNhapAdmin">Đăng nhập</button>
        </form>
      </div>
    </div>
  </body>
  <script>
    const eye = document.querySelector(".eye");
    const pupil = document.querySelector(".pupil");

    document.addEventListener("mousemove", (event) => {
      const eyeRect = eye.getBoundingClientRect();
      const eyeCenterX = eyeRect.left + eyeRect.width / 2;
      const eyeCenterY = eyeRect.top + eyeRect.height / 2;

      const deltaX = event.clientX - eyeCenterX;
      const deltaY = event.clientY - eyeCenterY;

      const angle = Math.atan2(deltaY, deltaX);
      const distance = Math.min(eyeRect.width / 4, eyeRect.height / 4);

      const pupilX = Math.cos(angle) * distance;
      const pupilY = Math.sin(angle) * distance;
      pupil.style.transform = `translate(${pupilX}px, ${pupilY}px)`;
    });
  </script>
</html>
