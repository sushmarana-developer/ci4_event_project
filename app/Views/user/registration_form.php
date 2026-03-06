<div class="container">
		<div class="row">
			<div class="col-md-10 reg-form">
			<?php if(session()->get("successMessage")){?>
			<h6><?php echo session()->get("successMessage");?></h6>
			<?php session()->remove("successMessage");}
			echo session()->getflashdata("successMessage1");?>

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
										<input type="text"  class="form-control" id="first_name" name="first_name">
										<p class="error">  <?= $validation->getError('first_name');?></p>
									</div>

									<!-- Middle Name -->
									<div class="col-md-4">
										<label for="middle_name">Middle Name</label>
										<input type="text"  class="form-control" id="middle_name"   name="middle_name">
										<p class="error">  <?= $validation->getError('middle_name');?></p>
									</div>

									<!-- Last Name -->
									<div class="col-md-4">
										<label for="last_name">Last Name</label>
										<input type="text" class="form-control" id="last_name" name="last_name">
										<p class="error">  <?= $validation->getError('last_name');?></p>
									</div>

								</div>
							</div>
						</div>
						 <div class="form-group row">
							<label for="mobile_no" class="col-sm-2 col-form-label">Phone Number</label>
							<div class="col-sm-10">
							  <input type="text" class="form-control" id="mobile_no"  name="mobile_no" placeholder="Phone number" maxlength ='10'>
							  <p class="error">  <?= $validation->getError('mobile_no');?></p>
							</div>
						 </div>
						 
						  <div class="form-group row">
							<label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
							<div class="col-sm-10">
							  <input type="email" name="email" class="form-control" id="email" value="">
							  <p class="error">  <?= $validation->getError('email');?></p>
							</div>
						 </div>
						   <div class="form-group row">
							<label for="dob" class="col-sm-2 col-form-label">Date of Birth</label>
							<div class="col-sm-10">
							  <input type="date"  name="dob" class="form-control" id="dob">
							  <p class="error">  <?= $validation->getError('dob');?></p>
							</div>
						 </div>
						  <div class="form-group row">
							<label for="inputEmail3" class="col-sm-2 col-form-label">Address</label>
							<div class="col-sm-10">
							  <input type="textarea" name="address" class="form-control" id="inputEmail3" placeholder="Address">
							  <p class="error">  <?= $validation->getError('address');?></p>
							</div>
						 </div>
						   <div class="form-group row">
							<label for="inputEmail3" class="col-sm-2 col-form-label">Joining Date</label>
							<div class="col-sm-10">
							  <input type="date"  name="joining_date" class="form-control" id="inputEmail3" >
							  <p class="error">  <?= $validation->getError('joining_date');?></p>
							</div>
						 </div>
						  <div class="form-group row">
							<label for="bank_name" class="col-sm-2 col-form-label">Bank Name</label>
							<div class="col-sm-10">
							  <input type="text" name ="bank_name" class="form-control" id="bank_name" placeholder="Bank Name">
							  <p class="error">  <?= $validation->getError('bank_name');?></p>
							</div>
						 </div>
						  <div class="form-group row">
							<label for="account_no" class="col-sm-2 col-form-label">Account Number</label>
							<div class="col-sm-10">
							  <input type="text" name="account_no" class="form-control" id="account_no" placeholder="account Number">
							  <p class="error">  <?= $validation->getError('account_no');?></p>
							</div>
						 </div>
						  <div class="form-group row">
							<label for="ifsc_code" class="col-sm-2 col-form-label">IFSC Code</label>
							<div class="col-sm-10">
							  <input type="text" name="ifsc_code" class="form-control" id="ifsc_code" placeholder="IFSC Code">
							   <p class="error">  <?= $validation->getError('ifsc_code');?></p>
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
</section>
</main>
<script>
const s = "java";
const s1 ="ja" +"va"
//console.log(s + "dev")
//console.log(s == s1)
//console.log(s.substring(0,1));
let n= 5;
for (let i = 0; i < n; i++) {
	
    for (let j = 1; j < n; j = j * 2) {
        console.log(i, j);
    }
	//console.log(i);
}
</script>