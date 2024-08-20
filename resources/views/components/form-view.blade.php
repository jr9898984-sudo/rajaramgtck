<?php  $col= "col-6";//$agent==0 ?"col-6":"col-12 mb-3";
 $formfloating= "form-floating mb-3"; //$agent==0 ?"form-floating mb-3":"form-floating"
  ?>
<div class="col-lg-6 py-6 px-5">
    <h1 class="display-5 mb-4">Post Your Requirement</h1>
    <p class="mb-4">Based on the past information, we do an assessment of your current process efficiency on Regulatory
        and Financial exposure perspectives. This will give you a fair idea of current and future risks and if you need
        any assistance in mitigating these risks, our service is at your door.</p>
    <form method="post">
        @csrf <!-- {{ csrf_field() }} -->
        <div class="row gx-3">
            <div class="{{ $col }}">
                <div class="form-floating">
                    <input type="text" class="form-control" id="name" name="name" required placeholder="XYZ">
                    <label for="form-floating-1">Your Name</label>
                </div>
            </div>
            <div class="{{ $col }}">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" required id="designation" name="designation"
                        placeholder="Designation">
                    <label for="form-floating-2">Designation</label>
                </div>
            </div>
            <div class="{{ $col }}">
                <div class="{{ $formfloating }}">
                    <input type="email" class="form-control" required id="email" name="email"
                        placeholder="name@example.com">
                    <label for="form-floating-2">Email address</label>
                </div>
            </div>
            <div class="{{ $col }}">
                <div class="{{ $formfloating }}">
                    <input type="phone" class="form-control" required id="phone" name="phone"
                        placeholder="+91XXXXXXXXXX">
                    <label for="form-floating-2">Mobile No.</label>
                </div>
            </div>
            <div class="{{ $col }}">
                <div class="{{ $formfloating }}">
                    <input type="text" class="form-control" required id="company" name="company" placeholder="XYZ">
                    <label for="form-floating-2">Company Name</label>
                </div>
            </div>
            <div class="{{ $col }}">
                <div class="form-floating">
                    <select class="form-select" required id="floatingSelect" name="floatingSelect"
                        aria-label="Your Requirement">
                        <option value="Labour Compliance Services">Labour Compliance Services </option>
                        <option value="Contract Staffing Operations">Contract Staffing Operations</option>
                        <option value="HR Process Health Assessment">HR Process Health Assessment</option>
                        <option value="Employment Advisory Services">Employment Advisory Services</option>
                    </select>
                    <label for="floatingSelect">Your Requirement</label>
                </div>
            </div>
            <div class="col-12">
                <button class="btns btn-secondary w-100 h-100" type="submit">Submit</button>
            </div>
        </div>
    </form>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $("form").submit(function (event) {
        event.preventDefault();
        console.log($('#_token').val());
        $.ajax({
            type: "POST",
            url:   '/sendDeatils',
            data: $(this).serialize(),
            success: function (msg) {
                alert("We have received your message and will contact you soon.");
                location.reload();
            }
        });
    });
</script>