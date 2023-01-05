<style>
	div.card:hover {
	  background-color:#fff0b3;
	  border: 1px solid orange;
	  border-radius: 5px;
	  box-shadow: 1px 1px;
	}
	div.card {
	  background-color:#fff;
	  border: 1px solid orange;
	}
</style>
<main class="content">
	<div class="container-fluid p-0">
		<div class="row">

			<div class="col-12 col-md-6 col-xl d-flex">
				<div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('employee-task') ?>';">
					<div class="card-body py-4">
						<div class="row">
							<div class="col-8">
								<h3 class="mb-2">
									<?php
										$tbl = 'tbl_emptodolist';
										$where = array(
											'empid' => $this->session->userdata('loginid')
										);
										$where['created_on >='] = date('Y-m-d 00:00:00');
										$where['created_on <='] = date('Y-m-d 23:59:59');
										echo $countu=$this->mm->getCount($where,$tbl);
									?>
								</h3>
								<div class="mb-0">New Task</div>
							</div>
							<div class="col-4 ml-auto text-right">
								<div class="d-inline-block mt-2">
									<i class="feather-lg text-primary" data-feather="award"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-12 col-md-6 col-xl d-flex">
				<div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('employee-task') ?>';">
					<div class="card-body py-4">
						<div class="row">
							<div class="col-8">
								<h3 class="mb-2">
									<?php
										$tbl = 'tbl_emptodolist';
										$where = array(
											'empid' => $this->session->userdata('loginid'),
											'status' => 0,
										);
										echo $countu=$this->mm->getCount($where,$tbl);
									?>
								</h3>
								<div class="mb-0">Pending Task</div>
							</div>
							<div class="col-4 ml-auto text-right">
								<div class="d-inline-block mt-2">
									<i class="feather-lg text-primary" data-feather="award"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-12 col-md-6 col-xl d-flex">
				<div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('employee-task') ?>';">
					<div class="card-body py-4">
						<div class="row">
							<div class="col-8">
								<h3 class="mb-2">
									<?php
										$tbl = 'tbl_emptodolist';
										$where = array(
											'empid' => $this->session->userdata('loginid'),
											'status' => 0,
											'task_date <' => date('Y-m-d')
										);
										//$where['created_on >='] = date('Y-m-d 00:00:00');
										//$where['created_on <='] = date('Y-m-d 23:59:59');
										echo $countu=$this->mm->getCount($where,$tbl);
									?>
								</h3>
								<div class="mb-0" style="color:red">Task cross due date</div>
							</div>
							<div class="col-4 ml-auto text-right">
								<div class="d-inline-block mt-2">
									<i class="feather-lg text-primary" data-feather="award"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-12 col-md-6 col-xl d-flex">
				<div class="card flex-fill" onclick="window.location.href = '<?php echo base_url('employee-task') ?>';">
					<div class="card-body py-4">
						<div class="row">
							<div class="col-8">
								<h3 class="mb-2">
									<?php
										$tbl = 'tbl_emptodolist';
										$where = array(
											'empid' => $this->session->userdata('loginid'),
											'status' => 1,
										);
										echo $countu=$this->mm->getCount($where,$tbl);
									?>
								</h3>
								<div class="mb-0">Complete Task</div>
							</div>
							<div class="col-4 ml-auto text-right">
								<div class="d-inline-block mt-2">
									<i class="feather-lg text-primary" data-feather="award"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			

		</div>
	</div>
</main>