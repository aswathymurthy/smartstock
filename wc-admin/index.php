<?php
include('includes/header.php');
include('includes/navbar.php');
include('includes/sidebar.php');
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Info Boxes -->
            <div class="row">
                <!-- Total Messages -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <?php
                            try {
                                $statement = $pdo->prepare("SELECT * FROM tbl_contact");
                                $statement->execute();
                                $total_messages = $statement->rowCount();
                            } catch (PDOException $e) {
                                $total_messages = 0;
                            }
                            ?>
                            <h3><?php echo $total_messages; ?></h3>
                            <p>Total Messages</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <a href="contact.php" class="small-box-footer">View Messages <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Total Services -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <?php
                            try {
                                $statement = $pdo->prepare("SELECT * FROM tbl_services");
                                $statement->execute();
                                $total_services = $statement->rowCount();
                            } catch (PDOException $e) {
                                $total_services = 0;
                            }
                            ?>
                            <h3><?php echo $total_services; ?></h3>
                            <p>Total Services</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <a href="services.php" class="small-box-footer">View services <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Total Views -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <?php
                            try {
                                $statement = $pdo->prepare("SELECT total_view FROM tbl_total_view WHERE id=1");
                                $statement->execute();
                                $row = $statement->fetch(PDO::FETCH_ASSOC);
                                $total_view = $row['total_view'] ?? 0;
                            } catch (PDOException $e) {
                                $total_view = 0;
                            }
                            ?>
                            <h3><?php echo $total_view; ?></h3>
                            <p>Total Views</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <a href="#" class="small-box-footer"><i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Social Media Section -->
            <div class="row">
                <section class="col-md-6 connectedSortable">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header p-2">
                                        <ul class="nav nav-pills">
                                            <li class="nav-item"><a class="nav-link active" href="#social" data-toggle="tab">Social Media</a></li>
                                        </ul>
                                    </div>
                                    <div class="card-body">
                                        <div class="tab-content">
                                            <div class="active tab-pane" id="social">
                                                <?php
                                                try {
                                                    $statement = $pdo->prepare("SELECT * FROM tbl_social");
                                                    $statement->execute();
                                                    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
                                                    $facebook = $twitter = $linkedin = $googleplus = $pinterest =  $youtube =$instagram = $tumblr =$flickr = $reddit = $snapshot  =$whatsapp=$quora =$stumbleupon=$delicious=$digg ="";

                                                    foreach ($result as $row) {
                                                        switch ($row['social_name']) {
                                                            case 'Facebook': $facebook = $row['social_url']; break;
                                                            case 'Twitter': $twitter = $row['social_url']; break;
                                                            case 'LinkedIn': $linkedin = $row['social_url']; break;
                                                            case 'Google Plus': $googleplus = $row['social_url']; break;
                                                            case 'Pinterest': $pinterest = $row['social_url']; break;
                                                            case 'YouTube': $youtube = $row['social_url']; break;
                                                            case 'Instagram': $instagram = $row['social_url']; break;
                                                            case 'tumblr': $tumblr = $row['social_url']; break;
                                                            case 'flicker': $flicker = $row['social_url']; break;
                                                            case 'Reddit': $reddit = $row['social_url']; break;
                                                            case 'Snapchat': $snapchat = $row['social_url']; break;
                                                            case 'Whatsapp': $whatsapp = $row['social_url']; break;
                                                            case 'Quora': $quora = $row['social_url']; break;
                                                            case 'Stumbleupon': $stumbleupon = $row['social_url']; break;
                                                            case 'Delicious': $delicious = $row['social_url']; break;
                                                            case 'Digg': $digg= $row['social_url']; break;
                                                     
                                                            
                                                            
                                                          
                                                        }
                                                    }
                                                } catch (PDOException $e) {
                                                    echo "<p>Error fetching social media data.</p>";
                                                }
                                                ?>
                                                <form class="form-horizontal" action="social-code.php" method="post">
                                                    <div class="box box-info">
                                                        <div class="box-body">
                                                            <p>If you do not want to show a social media link, leave the field blank.</p>

                                                            <div class="form-group">
                                                                <label class="col-sm-12 control-label">Facebook</label>
                                                                <div class="col-sm-12">
                                                                    <input type="text" class="form-control" name="facebook" value="<?php echo htmlspecialchars($facebook); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-12 control-label">Twitter</label>
                                                                <div class="col-sm-12">
                                                                    <input type="text" class="form-control" name="twitter" value="<?php echo htmlspecialchars($twitter); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-12 control-label">LinkedIn</label>
                                                                <div class="col-sm-12">
                                                                    <input type="text" class="form-control" name="linkedin" value="<?php echo htmlspecialchars($linkedin); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-12 control-label">Google Plus</label>
                                                                <div class="col-sm-12">
                                                                    <input type="text" class="form-control" name="googleplus" value="<?php echo htmlspecialchars($googleplus); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label class="col-sm-12 control-label">Pinterest</label>
                                                                <div class="col-sm-12">
                                                                    <input type="text" class="form-control" name="pinterest" value="<?php echo htmlspecialchars($pinterest); ?>">
                                                                </div>
                                                            </div>

                                                            <div class="form-group">
                                                            <label class="col-sm-12 control-label">Youtube</label>
                                                            <div class="col-sm-12">
                                                                <input type="text" class="form-control" name="youtube" value="<?php echo htmlspecialchars($youtube); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                                <label class="col-sm-12 control-label">Instagram</label>
                                                                <div class="col-sm-12">
                                                                    <input type="text" class="form-control" name="instagram" value="<?php echo htmlspecialchars($instagram); ?>">
                                                                </div>
                                                            </div>

                                                            <div class="form-group">
                                                            <label class="col-sm-12 control-label">Tumblr</label>
                                                            <div class="col-sm-12">
                                                                <input type="text" class="form-control" name="tumblr" value="<?php echo htmlspecialchars($tumblr); ?>">
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                        <label class="col-sm-12 control-label">Flickr</label>
                                                        <div class="col-sm-12">
                                                            <input type="text" class="form-control" name="flickr" value="<?php echo htmlspecialchars($flickr); ?>">
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                    <label class="col-sm-12 control-label">Reddit</label>
                                                    <div class="col-sm-12">
                                                        <input type="text" class="form-control" name="reddit" value="<?php echo htmlspecialchars($reddit); ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                <label class="col-sm-12 control-label">Snapshot</label>
                                                <div class="col-sm-12">
                                                    <input type="text" class="form-control" name="snapshot" value="<?php echo htmlspecialchars($snapshot); ?>">
                                                </div>
                                            </div>


                                            <div class="form-group">
                                            <label class="col-sm-12 control-label">Whatsapp</label>
                                            <div class="col-sm-12">
                                                <input type="text" class="form-control" name="whatsapp" value="<?php echo htmlspecialchars($whatsapp); ?>">
                                            </div>
                                        </div>


                                        <div class="form-group">
                                        <label class="col-sm-12 control-label">Quora</label>
                                        <div class="col-sm-12">
                                            <input type="text" class="form-control" name="quora" value="<?php echo htmlspecialchars($quora); ?>">
                                        </div>
                                    </div>


                                    <div class="form-group">
                                    <label class="col-sm-12 control-label">StumbleUpon</label>
                                    <div class="col-sm-12">
                                        <input type="text" class="form-control" name="stumbleupon" value="<?php echo htmlspecialchars($stumbleupon); ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                <label class="col-sm-12 control-label">Delicious</label>
                                <div class="col-sm-12">
                                    <input type="text" class="form-control" name="delicious" value="<?php echo htmlspecialchars($delicious); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                            <label class="col-sm-12 control-label">Digg</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" name="digg" value="<?php echo htmlspecialchars($digg); ?>">
                            </div>
                        </div>


                                                            <div class="form-group">
                                                                <div class="col-sm-12">
                                                                    <button type="submit" class="btn btn-success float-right" name="form1">Submit</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div> 
                                </div> 
                            </div> 
                        </div> 
                    </div> 
                </section> 
            </div> 
        </div> 
    </section>
</div>

<?php
include('includes/footer.php');
?>
