
  <div class="card">
    <div class="card-header">
      <h5 class="card-title mb-0">Personal info</h5>
    </div>
    <div class="card-body">
      <table class="table table-striped table-sm" id="dtlF">
        <tbody>
          <tr>
            <td><b>Name</b></td>
            <td><?php echo ucwords($emp->name); ?></td>
            <td><b>Email</b></td>
            <td><?php echo ucwords($emp->email); ?></td>
          </tr>
          <tr>
            <td><b>Mobile</b></td>
            <td><?php echo ucwords($emp->mobile); ?></td>
          </tr>
          <tr>
            <td><b>Login Id</b></td>
            <td><?php echo ucwords($emp->loginid); ?></td>
            <td><b>Password</b></td>
            <td><?php echo ucwords($emp->password); ?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>