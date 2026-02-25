<div class="container">
		<div class="row">
			<div class="col-md-10 reg-form">
				<div class="heading">
					<h3> Create new user</h3>
				</div>
				<?php $attribute = array("name" => "registration_form","id"=>"registration_form","action"=>"post");
				echo form_open('user/registration',$attribute);?>
					  <div class="form-row">
					  <div class="form-group row">
							<label for="login_id" class="col-sm-2 col-form-label">Login ID</label>
							<div class="col-sm-10">
							  <input type="text" class="form-control" id="login_id"  name="login_id" >
							</div>
						 </div>
						
						<div class="form-group row">
							<label class="col-md-2 col-form-label">Name</label>
							<div class="col-md-10">
								<div class="row">

									<!-- First Name -->
									<div class="col-md-4">
										<label for="first_name">First Name</label>
										<input type="text" 
											   class="form-control" 
											   id="first_name" 
											   name="first_name">
									</div>

									<!-- Middle Name -->
									<div class="col-md-4">
										<label for="middle_name">Middle Name</label>
										<input type="text"  class="form-control" id="middle_name"   name="middle_name">
									</div>

									<!-- Last Name -->
									<div class="col-md-4">
										<label for="last_name">Last Name</label>
										<input type="text" class="form-control" id="last_name" name="last_name">
									</div>

								</div>
							</div>
						</div>
						 <div class="form-group row">
							<label for="mobile_no" class="col-sm-2 col-form-label">Phone Number</label>
							<div class="col-sm-10">
							  <input type="text" class="form-control" id="mobile_no"  name="mobile_no" placeholder="Phone number">
							</div>
						 </div>
						 
						  <div class="form-group row">
							<label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
							<div class="col-sm-10">
							  <input type="email" name="email" class="form-control" id="email" value="<?= esc("email")?>">
							</div>
						 </div>
						   <div class="form-group row">
							<label for="dob" class="col-sm-2 col-form-label">Date of Birth</label>
							<div class="col-sm-10">
							  <input type="date"  name="dob" class="form-control" id="dob" placeholder="Alternate Number">
							</div>
						 </div>
						  <div class="form-group row">
							<label for="inputEmail3" class="col-sm-2 col-form-label">Address</label>
							<div class="col-sm-10">
							  <input type="textarea" name="address" class="form-control" id="inputEmail3" placeholder="Address">
							</div>
						 </div>
						   <div class="form-group row">
							<label for="inputEmail3" class="col-sm-2 col-form-label">Joining Date</label>
							<div class="col-sm-10">
							  <input type="date"  name="joining_date" class="form-control" id="inputEmail3" placeholder="Alternate Number">
							</div>
						 </div>
						  <div class="form-group row">
							<label for="bank_name" class="col-sm-2 col-form-label">Bank Name</label>
							<div class="col-sm-10">
							  <input type="text" name ="bank_name" class="form-control" id="bank_name" placeholder="Bank Name">
							</div>
						 </div>
						  <div class="form-group row">
							<label for="account_no" class="col-sm-2 col-form-label">Account Number</label>
							<div class="col-sm-10">
							  <input type="text" name="account_no" class="form-control" id="account_no" placeholder="Account Number">
							</div>
						 </div>
						  <div class="form-group row">
							<label for="ifsc_code" class="col-sm-2 col-form-label">IFSC Code</label>
							<div class="col-sm-10">
							  <input type="text" name="ifsc_code" class="form-control" id="ifsc_code" placeholder="IFSC Code">
							</div>
						 </div>
						 <div class="form-group row">
							<label for="inputEmail3" class="col-sm-2 col-form-label"></label>
							<div class="col-sm-10">
							  <button type="submit" class="btn btn-primary">Submit</button>
							</div>
						 </div>
				<?php echo form_close();?>				
			</div>
		</div>
	</div>
	<canvas id="mycanvas" width = "200" height="400" style="border:1px solid grey"></canvas>
</section>
</main>
<script>
const s = "java";
const s1 ="ja" +"va"
//console.log(s + "dev")
console.log(s == s1)
console.log(s.substring(0,1));
const canvas = document.getElementById("mycanvas");
const ctx = canvas.getContext("2d");
console.log(ctx);
ctx.beginPath();
ctx.moveTo(10,10);
ctx.lineTo(10, 200);
ctx.lineTo(70, 200);
ctx.strokeStyle = "red";
ctx.stroke();
</script>