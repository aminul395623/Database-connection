<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Register</title>
    <link rel="stylesheet" href="css/bootstrap.mi.css">
</head>
<body>
    <form class=" needs-validation" novalidate>
      <div class="mb-3">
        <label for="" class="form-label"> First Name</label>
           <input type="f_name" name="f_name" class="form-control" id="" aria-describedby="emailHelp" required>
             <div class="invalid-feedback">
            Please choose your  first username.
          </div>
      </div>

          <div class="mb-3">
            <label for="" class="form-label">Last Name</label>
              <input type="text"  name="last_name" class="form-control" id="" required>
        i      </dv>
                  <div class="invalid-feedback">
                  Please choose your last username.
              </div>

        <div class="mb-3">
          <label for="" class="form-label"> Email </label>
            <input type="email" class="form-control" id=""required>
               <div class="invalid-feedback">
              Please select your valid email
            </div>

   <div class="mb-3">
     <label for="" class="form-label"> Password </label>
       <input type=" password"  name="" class="form-control"required >
       </div>
         <div class="invalid-feedback">
        Please select your valid password.
      </div>

    <div class="mb-3">
        <label for="" class="form-label"> Confirm Password </label>
          <input type=" confirm_password" name="password_confirm" class="form-control" id="required">
           </div>
             <div class="invalid-feedback">
            Please select your confirm password.
          </div>

              <div class="mb-3">
                  <label for="exampleInputPassword1" class="form-label" id  class = "h2" > Gender </label>
                  <input type=" gender" name="gender" class="form-control" id="exampleInputPassword1"required>
                </div>
                  <div class="invalid-feedback">
                      Please select your gender name .
                    </div>

      <div class="mb-3">
          <label for="" class="form-label">  Phone Number </label>
          <input type="phone_number" name="phone_name" class="form-control" id=""required>
        </div>
          <div class="invalid-feedback">
              Please type your phone number.
            </div>
        
      <div class="mb-3">
        <label for="formFile" class="form-label">image</label>
        <input class="form_control" type="file"  name="file_images" id="formFile"required>
      </div>
          <div class="invalid-feedback">
              Please choose your image
            </div>

    <div class="mb-3">
        <label for="uuid" class="form-label">  UUID </label>
        <input type=" phone_number" name="uuid" class="form-control" id="required"> 
      </div>
        <div class="invalid-feedback">
            Please choose your uuid
          </div>

      <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="exampleCheck1">
        <label class="form-check-label" for="exampleCheck1">Check me out</label>
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    <script src="js/bootstrap.bandel.js"></script>
</body>
</html>