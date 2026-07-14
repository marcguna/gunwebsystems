<?php session_start(); ?>  					<!-- If we use "$SESSION" variable, we have to do "session_start();"   -->
<?php include('header.php'); ?>
<?php include('sidebar.php'); ?>

    <!-- --------- Select Badge Group List ----------------------- -->
<?php
require_once("./includes/db.class.php");
$conn = new mySqlDB;

$inq = "SELECT * FROM badge_group";
$result1 = $conn->selector($inq); // Scout Master's Award
?>

    <!-- --------------------------- Search & Clear Button Caption Change When Click ----------------------------------------------------------------- -->
<?php
if(!empty($_POST) && count($_POST)>0)
{
    $actionType ="clear";
    $buttonCaption = "Clear Record";
}
else
{
    $actionType ="searchrec";
    $buttonCaption = "Search Record";
}
?>


    <!-- --------------------------- Search From Ref No (Search Button) ------------------------------------------------------------------------------ -->
<?php

if(isset($_POST['searchbtn']))
{
    // id to search
    $id = $_POST['txtregno'];

    // mysql search query
    $inq = "SELECT `scout_reg_no`,`name_intials`,`contact_no`,`troop_name`,`pic_path` FROM `scout_details` WHERE `scout_reg_no` = '$id' LIMIT 1";

    // $inq = "SELECT pb.`scout_reg_no`,pb.`scout_name`,pb.`troop_name`,pb.`contact_no`,pb.`group_name`,pb.`badge_name`,pb.`dop`,sd.`pic_path`
    // FROM  `proficiency_badges` as pb ,scout_details as sd
    // WHERE `pb`.`scout_reg_no` = `sd`.`scout_reg_no`
    // AND   `sd`.`scout_reg_no` = '$id'
    // LIMIT 1";

    $result = $conn->selector($inq);

    if(mysqli_num_rows($result) > 0)
    {


     $resultFound="1";



        while ($row = mysqli_fetch_array($result))
        {
            extract($row);
        }
    }
    else {
        if(isset($_GET))
        {
            $_GET['msg'] = "Proficiency Badge Record Not found";
        }
        $scout_reg_no 	= "";
        $name_intials 	= "";
        $contact_no 	= "";
        $troop_name 	= "";
        $pic_path 		= "";
    }
}
// in the first time inputs are empty
else {
    $scout_reg_no 	= "";
    $name_intials 	= "";
    $contact_no 	= "";
    $troop_name 	= "";
    $pic_path 		= "";
}
?>

    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <link rel="stylesheet" href="css/badges.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>

    <script src="js/sweetalert.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <div class="formname">
        <h2>Proficiency Badges Details</h2>
    </div>
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <form action="#" method="post" enctype="multipart/form-data" autocomplete="off" >				<!-- Start "Form1" -->
        <div class="formFields col-md-10">															<!-- Start "formFields col-md-10" -->
            <!-- ----------------------------- View Succesfully Add Message for New User Add ------------------------------------------------ -->
            <div class="from-msg col-md-10">
                <?php
                if(isset($_GET["msg"]))
                {
                    //echo "<script>swal('$_GET[msg]','','success');</script>";
                    ?>
                    <script>
                        $(document).ready(function(){
                            $("#txtscoutname").focus();
                            Swal.fire('<?php echo $_GET['msg']; ?>','','');
                            // Refresh the Page
                            window.history.pushState("object or string", "Scout Prograssive Details", "./badges.php");
                        });
                    </script>
                    <?php
                }
                ?>
            </div>
            <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
            <div class="record-container-1 col-md-10">					<!-- Start "record-container-1 col-md-10" -->
                <!-- ------------------------------------------------------ data-set1 ----------------------------------------------------------- -->
                <div class="pragraph-title-1">
                    <h5>Scouter Details</h5>
                </div>
                <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
                <div class="data-set1">									<!-- Start "data-set1" -->
                    <div class="form-group row">						<!-- Start "form-group row1" -->
                        <!-- ------------------------------------------------------ -->
                        <div class="record-set-left col-md-6">
                            <label for="" class="form-label col-md-4">Scout Reg No</label>
                            <div class="form-field col-md-4">
                                <input type="text" name="txtregno" id="txtregno" value="<?php echo $scout_reg_no;?>" class="form-control form-control-sm"
                                       disabled required>
                            </div>

                            <div class="button col-md-2">
                                <button type="" name="searchbtn" id="searchbtn" class="btn btn-primary">Search</button>
                            </div>

                            <div class="button col-md-2">
                                <a href="badges.php" id="clearbtn" class="btn btn-primary">Clear</a>
                            </div>
                        </div>

                        <div class="record-set-right col-md-6">
                            <label for="" class="form-label col-md-4"></label>
                            <div class="form-field col-md-8">

                            </div>
                        </div>

    </form>	<!-- End "Form" -->
    <!-- --------------------------------------------------------------------------------------------------------------------------------- -->
    <form action="badgesadd.php" method="post" enctype="multipart/form-data" autocomplete="off">		<!-- Start "Form" -->
        <!-- ------------------------------------------------------ -->
        <div class="record-set-left col-md-6">
            <label for="" class="form-label col-md-4">Scout Name</label>
            <div class="form-field col-md-8">
                <input type="text" name="txtscoutname" id="txtscoutname" value="<?php echo $name_intials;?>" class="form-control form-control-sm"
                       disabled required>
            </div>
        </div>

        <div class="record-set-right col-md-6">
            <label for="" class="form-label col-md-4">Troop Name</label>
            <div class="form-field col-md-8">
                <input type="text" name="txttroopname" id="txttroopname" value="<?php echo $troop_name;?>" class="form-control form-control-sm"
                       disabled>
            </div>
        </div>
        <!-- ------------------------------------------------------ -->
        <div class="record-set-left col-md-6">
            <label for="" class="form-label col-md-4">Cub Reg No</label>
            <div class="form-field col-md-8">
                <input type="text" name="txtcubregno" id="txtcubregno"  value="<?php echo $contact_no;?>" class="form-control form-control-sm" disabled>
            </div>
        </div>

        <div class="record-set-right col-md-6">
            <label for="" class="form-label col-md-4">Contact No</label>
            <div class="form-field col-md-8">
                <input type="text" name="txtcontact" id="txtcontact"  value="<?php echo $contact_no;?>" class="form-control form-control-sm"
                       disabled>
            </div>
        </div>
        <!-- ------------------------------------------------------ -->
        </div>		<!-- End "form-group row1" -->
        </div>			<!-- End "data-set1" -->
        </div>				<!-- End "record-container-1 col-md-10" -->
        <!-- ---------------------------------------- Load Picture ---------------------------------------------------------------------- -->
        <div class="load-image col-md-2">
            <img src="<?php echo $pic_path;?>" id="cuspic" width="130px">
        </div>
        <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
        <br>
        <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
        <div class="record-container-2 col-md-12">				<!-- Start "record-container-2 col-md-12" -->
            <!-- ------------------------------------------------------ data-set2 ----------------------------------------------------------- -->
            <div class="pragraph-title-1">
                <h5>Proficiency Badge Enter</h5>
            </div>
            <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
            <div class="data-set2">								<!-- Start "data-set2" -->
                <div class="form-group row">					<!-- Start "form-group row2" -->
                    <!-- ---------------------------------------------------- Proficiency Badge -------------------------------------------------------- -->
                    <div class="record-set-left col-md-4">
                        <label for="" class="form-label col-md-4">Group Name</label>
                        <div class="form-field col-md-8">
                            <select type="text" name="txtpbgroup" id="txtpbgroup" class="form-control form-control-sm" required>
                                <option value="0"></option>
                                <?php while($row1 = mysqli_fetch_array ($result1)):;?>
                                    <option value="<?php echo $row1[1];?>"> <?php echo $row1[1];?> </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>

                    <div class="record-set-middle col-md-4">
                        <label for="" id="lbl_dueint" class="form-label col-md-4">Badge Name</label>
                        <div class="form-field col-md-8">
                            <input type="text" name="txtpbadge" id="txtpbadge" class="form-control form-control-sm" required>
                        </div>
                    </div>

                    <div class="record-set-right col-md-4">
                        <label for="" class="form-label col-md-4">Date of Pass</label>
                        <div class="form-field col-md-8">
                            <input type="text" name="txtpbdate" id="txtpbdate" class="form-control form-control-sm"
                                   onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" required>
                        </div>
                    </div>
                    <!-- ------------------------------------------------------ -->
                    <br><br>
                    <!-- ------------------------------------------------------ -->
                </div>		<!-- Start "form-group row2" -->
            </div>			<!-- End "data-set2" -->
        </div>				<!-- End "record-container-2 col-md-12" -->
        <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
        <br><br>
        <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
        <div class="record-container-3 col-md-12">				<!-- Start "record-container-3 col-md-12" -->
            <div class="form-button col-md-12">
                <button type="button" id="clickon" class="btn btn-primary"><?php echo $buttonCaption;?></button>  		<!-- Search Button -->
                <button type="submit" class="btn btn-primary" onclick="javascript:assignVal()">Save Records</button>	<!-- Save Button -->
                <a href="dashboard.php" class="btn btn-primary">Exit</a>
            </div>

            <br><br><br><br>
        </div>													<!--End "record-container-3 col-md-12" -->
        <!-- ------------------------------------------ Hidden Textbox ------------------------------------------------------------------>
        <input type="hidden" name="txtuser" value="<?php echo $_SESSION['user_name']; ?>" class="form-control form-control-sm">
        <input type="hidden" name="actionType" id="actionType" value="<?php echo $actionType; ?>">

        <input type="hidden" name="hidregno" 		id="hidregno">
        <input type="hidden" name="hidscoutname" 	id="hidscoutname">
        <input type="hidden" name="hidtroop" 		id="hidtroop">
        <input type="hidden" name="hidcubregno" 	id="hidcubregno">
        <input type="hidden" name="hidcontact" 		id="hidcontact">

        <!-- ------------------------------------------ Save Badges Display in Table ------------------------------------------------- -->
        <div class="table-container col-md-11">									<!-- Start "table-container col-md-11" -->
            <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
            <div class="pragraph-title-2">
                <h5>Passed Proficiency Badges List</h5>
            </div>
            <!-- --------------------------------------------- -->
            <div class="table-data col-md-12">									<!-- Start "table-data col-md-12" -->
                <table>
                    <thead>
                    <tr>
                        <th>GROUP NAME</th>
                        <th>BADGE NAME</th>
                        <th>DATE OF PASSED</th>
                    </tr>
                    </thead>

                    <?php
                    require_once("./includes/db.class.php");
                    $conn = new mySqlDB;

                    $inq = "SELECT `group_name`,`badge_name`,`dop` FROM `proficiency_badges` WHERE `scout_reg_no` = '$id'";

                    $result = $conn->selector($inq);

                    while ($row = mysqli_fetch_array($result))
                    {
                        ?>
                        <tr>
                            <td> <?php echo $row['group_name']; ?> </td>
                            <td> <?php echo $row['badge_name']; ?> </td>
                            <td> <?php echo $row['dop']; ?> </td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>	<br><br>
            </div>																<!-- End "table-data col-md-12" -->
        </div>																	<!-- End "table-container col-md-11" -->
        <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
        </div>	<!-- End "formFields col-md-10" -->
    </form>	<!-- End "Form1" -->


    <!-- --------------------------- Customer Details Search ------------------------------------------------------------------------ -->
    <script>
        $(document).ready(function(){

            $('#txtscoutname').autocomplete({
                source: "name_find2.php",
                minLength: 1,
                select: function(event, ui)
                {
                    $('#txtscoutname').val(ui.item.value);
                    $('#txtregno').val(ui.item.cusid);
                    // $('#txttroopname').val(ui.item.Trname);
                    // $('#txtcontact').val(ui.item.Tcon);
                    // $('#txtcubregno').val(ui.item.cubreg);
                }

            }).data('ui-autocomplete')._renderItem = function(ul, item){
                return $("<li class='ui-autocomplete-row'></li>")
                    .data("item.autocomplete", item)
                    .append(item.label)
                    .appendTo(ul);
            };
        });
    </script>


    <!-- ---------------------------  Hide & View Search Button and Button Caption Change & Set Focus -------------------------- -->
    <script type="text/javascript">
        $(document).ready(function() {
            $("#searchbtn").hide();

            <?php
            if($buttonCaption != "Clear Record")
            {
                echo "$(\"#clearbtn\").hide();";
                echo "$(\"#clickon\").prop(\"onclick\", \"frmclear()\");";
            }
            ?>

            $("#clickon").click(function()
            {
                $("#searchbtn").show(250);
                $("#txtregno").prop("disabled", false);
                $("#txtscoutname").prop("disabled", false);
                $("#txtscoutname").focus();
            });

            $("#searchbtn").click(function()
            {
                $("#clearbtn").show(250);
            });
        });
    </script>

    <!-- --------------------------- Convert to UPPERCASE ----------------------------------------------------------- -->
    <script type="text/javascript">
        function forceInputUppercase(e)
        {
            var start = e.target.selectionStart;
            var end = e.target.selectionEnd;
            e.target.value = e.target.value.toUpperCase();
            e.target.setSelectionRange(start, end);
        }

        document.getElementById("txtpbadge").addEventListener("keyup", forceInputUppercase, false);
        document.getElementById("txtregno").addEventListener("keyup", forceInputUppercase, false);
    </script>

    <!-- --------------------------- Disable After Search --------------------------------------------------------------------- -->
<?php if(isset($_POST["searchbtn"]))
{
    ?>
    <script type="text/javascript" charset="utf-8" async defer>
        // disableResult();
        function disableResult()
        {
            document.getElementById("txtregno").disabled 	 	= true;
            document.getElementById("txtscoutname").disabled 	= true;
            document.getElementById("txttroopname").disabled 	= true;
            document.getElementById("txtcubregno").disabled 	= true;
            document.getElementById("txtcontact").disabled 	 	= true;
        }
    </script>
    <?php
}
?>

    <!-- --------------------------- After Disable in Search Fields to Save ------------------------------------------------------- -->
    <script type="text/javascript">
        function assignVal()
        {
            document.getElementById("hidregno").value 		= document.getElementById("txtregno").value;
            document.getElementById("hidscoutname").value 	= document.getElementById("txtscoutname").value;
            document.getElementById("hidtroop").value 		= document.getElementById("txttroopname").value;
            document.getElementById("hidcubregno").value 	= document.getElementById("txtcubregno").value;
            document.getElementById("hidcontact").value 	= document.getElementById("txtcontact").value;
        }
    </script>


    <!-- --------------------------------------------------------------------------------------------------------------------- -->
<?php
echo  "<script> disableResult(); </script>";
include('footer.php');
?>
