<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
	<meta name="author" content="">
	<title>Franchise Dashboard</title>
	<link href="<?php echo base_url("assets/admin/"); ?>css/app.css" rel="stylesheet">
	<style>
		.ball {
			position: absolute;
			border-radius: 100%;
			opacity: 0.7;
		}
	</style>

</head>
<?php
$mnt = date('i');
?>
<?php
$number = $mnt;
if ($number % 2 == 0) {
	$clr = 'white';
} else {
	$clr = 'black';
}
?>

<body style="background-color:<?php echo $clr; ?>">
	<main class="main h-100 w-100">
		<div class="container h-100">
			<div class="row h-100">

				<div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						<div class="text-center mt-4">
							<div class="col-sm-12 col-lg-12 col-md-12">
								<?php if ($this->session->flashdata('error_msg')) { ?>
									<div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
										<div class="alert-icon">
											<i class="far fa-fw fa-bell"></i>
										</div>
										<div class="alert-message">
											<strong>
												<?php echo $this->session->flashdata('error_msg'); ?>
											</strong>
										</div>
										<button type="button" class="close" data-dismiss="alert" aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
									</div>
								<?php } ?>
							</div>
							<h1 class="h2" style="color:#32a852">Welcome to Franchise Dashboard</h1>
							<p class="lead" style="color:#32a852">
								Sign in to your account to continue
							</p>
						</div>

						<div class="card">
							<div class="card-body">
								<div class="m-sm-4">
									<form method="post" action="<?= base_url('FranchiseLogin/signin'); ?>">
										<div class="form-group">
											<label>Username</label>
											<input class="form-control form-control-lg" type="text" name="username" placeholder="Enter your username" />
										</div>
										<div class="form-group">
											<label>Password</label>
											<input class="form-control form-control-lg" type="password" name="password" placeholder="Enter your password" />
										</div>
										<div class="text-center mt-3">
											<button type="submit" class="btn btn-lg btn-primary">Sign in</button>
										</div>
										<div class="text-center mt-3">
											<a href="<?php echo base_url('FranchiseLogin/forgotPassword'); ?>">Forgot Password?</a>
										</div>
										<div class="text-center mt-3">
											<h5><a href="<?php echo base_url(); ?>">Home</a></h5>
										</div>
									</form>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</main>
	<script>
		// Some random colors
		const colors = ["#3CC157", "#2AA7FF", "#1B1B1B", "#FCBC0F", "#F85F36"];

		const numBalls = 50;
		const balls = [];

		for (let i = 0; i < numBalls; i++) {
			let ball = document.createElement("div");
			ball.classList.add("ball");
			ball.style.background = colors[Math.floor(Math.random() * colors.length)];
			ball.style.left = `${Math.floor(Math.random() * 100)}vw`;
			ball.style.top = `${Math.floor(Math.random() * 100)}vh`;
			ball.style.transform = `scale(${Math.random()})`;
			ball.style.width = `${Math.random()}em`;
			ball.style.height = ball.style.width;

			balls.push(ball);
			document.body.append(ball);
		}

		// Keyframes
		balls.forEach((el, i, ra) => {
			let to = {
				x: Math.random() * (i % 2 === 0 ? -11 : 11),
				y: Math.random() * 12
			};

			let anim = el.animate(
				[{
						transform: "translate(0, 0)"
					},
					{
						transform: `translate(${to.x}rem, ${to.y}rem)`
					}
				], {
					duration: (Math.random() + 1) * 2000, // random duration
					direction: "alternate",
					fill: "both",
					iterations: Infinity,
					easing: "ease-in-out"
				}
			);
		});
	</script>
	<script src="<?php echo base_url("assets/admin/"); ?>js/app.js"></script>
</body>

</html>