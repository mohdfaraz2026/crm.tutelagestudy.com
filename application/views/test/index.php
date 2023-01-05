<!doctype html>
<html>
    <body>
    
        <table border='0'>

            <!-- City -->
            <tr>
                <td>City</td>
                <td>
                    <select id='sel_city'>
                        <option>-- Select city --</option>
                        <?php
                        foreach($cities as $city){

                            echo "<option value='".$city['id']."'>".$city['cityname']."</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <!-- Department -->
            <tr>
                <td>Department</td>
                <td>
                    <select id='sel_depart'>
                        <option>-- Select deparment --</option>
                    </select>
                </td>
            </tr>

            <!-- User -->
            <tr>
                <td>User</td>
                <td>
                    <select id='sel_user'>
                        <option>-- Select user --</option>
                    </select>
                </td>
            </tr>
        </table>
         
        <!-- Script -->
        <script src="<?php echo base_url(); ?>script/jquery-3.0.0.js"></script>

        <script type='text/javascript'>
            // baseURL variable
            var baseURL= "<?php echo base_url();?>";
            
            $(document).ready(function(){
                
                // City change
                $('#sel_city').change(function(){
                    var city = $(this).val();

                    // AJAX request
                    $.ajax({
                        url:'<?=base_url()?>/User/getCityDepartment',
                        method: 'post',
                        data: {city: city},
                        dataType: 'json',
                        success: function(response){

                            // Remove options
                            $('#sel_user').find('option').not(':first').remove();
                            $('#sel_depart').find('option').not(':first').remove();

                            // Add options
                            $.each(response,function(index,data){
                                $('#sel_depart').append('<option value="'+data['id']+'">'+data['depart_name']+'</option>');
                            });
                        }
                    });
                });
                
                // Department change
                $('#sel_depart').change(function(){
                    var department = $(this).val();

                    // AJAX request
                    $.ajax({
                        url:'<?=base_url()?>/User/getDepartmentUsers',
                        method: 'post',
                        data: {department: department},
                        dataType: 'json',
                        success: function(response){
                            
                            // Remove options
                            $('#sel_user').find('option').not(':first').remove();

                            // Add options
                            $.each(response,function(index,data){
                                $('#sel_user').append('<option value="'+data['id']+'">'+data['name']+'</option>');
                            });
                        }
                    });
                });
                
            });
        </script>
    </body>
</html>