<?php
session_start();
include("config.php");

$_SESSION['errorimport'] = "";

if(!isset($_SESSION['id'])){
	header('location: login.php');
}
else{
	if((!preg_match("#Commandes#",$_SESSION['roles']) AND $_SESSION['type'] == "moderator") OR $_SESSION['type'] == "dlm" OR $_SESSION['type'] == "subdlm"){	
		header('location: 404.php');
	}
}

if(isset($_SESSION['id']) AND isset($_SESSION['fullname'])){
?>
<!DOCTYPE html>
<html lang="zxx">
	<head>
		<meta charset="utf-8">
		<title>StockOUT - CPanel</title>
		<meta name="description" content="StockOUT - CPanel">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="robots" content="noindex,nofollow" />
		<!-- General CSS Settings -->
		<link rel="stylesheet" href="css/general_style.css">
		<!-- Main Style of the template -->
		<link rel="stylesheet" href="css/main_style.php">
		<!-- Landing Page Style -->
		<link rel="stylesheet" href="css/reset_style.css">
		<!-- Awesomefont -->
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.1/css/all.css" integrity="sha384-5sAR7xN1Nv6T6+dT2mhtzEpVJvfS3NScPQTrOxhwjIuvcA67KV2R5Jz6kr4abQsz" crossorigin="anonymous">
		<!-- DateRangePicker -->
		<link rel="stylesheet" type="text/css" href="css/daterangepicker.css" />
		<!-- Fav Icon -->
		<link rel="shortcut icon" href="../favicon.ico">
		<?php include("onesignal.php");?>
	</head>
	<body>

		<!-- Wrapper -->
		<div class="lx-wrapper">
			<!-- Header -->
			<div class="lx-header">
				<?php include('header.php');?>
			</div>
			<!-- Main -->
			<div class="lx-main">
				<div class="lx-main-leftside">
					<?php include('mainmenu.php');?>
				</div>
				<!-- Main Content -->
				<div class="lx-main-content">
					<div class="lx-page-header">
						<h2>Confirmation</h2>
					</div>
					<div class="lx-clear-fix"></div>
					<?php
					$back = $bdd->query("SELECT fullname,dateactive FROM users WHERE type='worker' AND trash='1'");
					if($_SESSION['type'] == "moderator" AND $back->rowCount() > 0){
					?>
					<div class="lx-g1">
						<div class="lx-stats-bloc">
							<ul class="lx-workers-state">
								<?php
								while($row = $back->fetch()){
									$class = " lx-connected";
									if($row['dateactive'] != ""){
										if($row['dateactive'] < (time() - (60*20))){
											$class = " lx-disconnected";
										}
										elseif($row['dateactive'] < (time() - (60*10))){
											$class = " lx-halfconnected";
										}
									}
									else{
										$class = " lx-disconnected";
									}
									?>
								<li><i class="fa fa-circle<?php echo $class;?>"></i> <?php echo $row['fullname'];?></li>
									<?php
								}
								?>
							</ul>
						</div>
					</div>
					<?php
					}
					?>
					<div class="lx-clear-fix"></div>
					<div class="lx-page-content">
						<div class="lx-g1">
							<div class="lx-keyword">
								<label><a href="javascript:;" class="lx-search-keyword"><i class="fa fa-search"></i></a><input type="text" name="keyword" id="keyword" placeholder="Mot clé" data-table="confirmation" /></label>
								<label style="<?php if($_SESSION['type'] != "moderator"){echo "display:none;";}?>">
									<select name="dlm" id="worker">
										<option value="">Tous les employés</option>
										<?php
										$back = $bdd->query("SELECT id,fullname FROM users WHERE type='worker' AND trash='1' ORDER BY fullname");
										if($_SESSION['type']=="worker"){
											$back = $bdd->query("SELECT id,fullname FROM users WHERE type='worker' AND id='".$_SESSION['id']."' AND trash='1' ORDER BY fullname");		
										}
										while($row = $back->fetch()){
											?>
										<option value="<?php echo $row['id'];?>" <?php if($row['id'] == $_SESSION['id']){echo "selected";}?>><?php echo $row['fullname'];?></option>
											<?php 
										}
										?>
									</select>
								</label>
								<label style="<?php if($_SESSION['type'] != "moderator" AND $_SESSION['type'] != "worker"){echo "display:none;";}?>">
									<select name="dlm" id="dlm">
										<option value="">Tous les livreurs</option>
										<?php
										$back = $bdd->query("SELECT id,fullname FROM users WHERE type='dlm' AND trash='1' ORDER BY fullname");
										if($_SESSION['type']=="dlm"){
											$back = $bdd->query("SELECT id,fullname FROM users WHERE type='dlm' AND id='".$_SESSION['id']."' AND trash='1' ORDER BY fullname");		
										}
										while($row = $back->fetch()){
											?>
										<option value="<?php echo $row['id'];?>" <?php if($row['id'] == $_SESSION['id']){echo "selected";}?>><?php echo $row['fullname'];?></option>
											<?php 
										}
										?>
									</select>
								</label>
								<label>
									<select name="city" id="city">
										<option value="">Tous les villes</option>
										<?php
										$back = $bdd->query("SELECT DISTINCT city FROM shippingfees ORDER BY city");
										if($_SESSION['type']=="dlm"){
											$back = $bdd->query("SELECT DISTINCT city FROM shippingfees WHERE dlm='".$_SESSION['id']."' ORDER BY city");
										}
										while($row = $back->fetch()){
											?>
										<option value="<?php echo $row['city'];?>"><?php echo $row['city'];?></option>
											<?php 
										}
										?>
									</select>
								</label>
								<label>
									<select name="product" id="product">
										<option value="">Tous les produits</option>
										<?php
										$back = $bdd->query("SELECT DISTINCT product FROM stocks WHERE trash='1' ORDER BY id");
										if($_SESSION['type']=="dlm"){
											$back = $bdd->query("SELECT DISTINCT product FROM stocks WHERE dlm='".$_SESSION['id']."' AND trash='1' ORDER BY id");
										}
										while($row = $back->fetch()){
											$back1 = $bdd->query("SELECT id,title FROM products WHERE id='".$row['product']."'");
											$row1 = $back1->fetch();
											?>
										<option value="<?php echo $row1['id'];?>"><?php echo $row1['title'];?></option>
											<?php 
										}
										?>
									</select>
								</label>
								<label style="<?php if($_SESSION['type'] != "moderator" AND $_SESSION['type'] != "worker"){echo "display:none;";}?>">
									<select name="store" id="store">
										<option value="">Tous les boutique</option>
										<?php
										$back = $bdd->query("SELECT id,name FROM stores WHERE trash='1' ORDER BY name");
										while($row = $back->fetch()){
											?>
										<option value="<?php echo $row['id'];?>"><?php echo $row['name'];?></option>
											<?php 
										}
										?>
										<option value="0">Sans boutique</option>
									</select>
								</label>
								<label style="<?php if($_SESSION['type'] != "moderator" AND $_SESSION['type'] != "worker"){echo "display:none;";}?>">
									<select name="source" id="source">
										<option value="">Tous les sources</option>
										<option value="Site">Site</option>
										<option value="WhatsApp">WhatsApp</option>
										<option value="Téléphone">Téléphone</option>
										<option value="Messenger">Messenger</option>
									</select>
								</label>
								<label class="lx-advanced-select">
									<i class="fa fa-caret-down"></i>
									<input type="text" name="state" id="multistate" data-table="coli" value="<?php if(isset($_GET['s'])){if($_GET['s'] != ""){echo $_GET['s'];}}?>" placeholder="Choisissez une état" readonly />
									<div>
										<a href="javascript:;" class="lx-state-empty">Vider</a>
										<a href="javascript:;" class="lx-state-filter">Filtrer</a>
										<div class="lx-clear-fix"></div>
										<ul>
											<?php
											$back = $bdd->query("SELECT state FROM trackingstates WHERE phases LIKE '%Confirmation%' AND trash='1' ORDER BY state");
											while($row = $back->fetch()){
												?>
											<li><label><input type="checkbox" name="multistate" value="<?php echo $row['state'];?>" <?php if(isset($_GET['s'])){if(preg_match("#".str_replace(",","|",$_GET['s'])."#",$row['state'])){echo "checked";}}?> /> <?php echo $row['state'];?><del class="checkmark"></del></label></li>
												<?php
											}
											?>
										</ul>
									</div>
								</label>
								<label><input type="text" name="dateadd" id="dateadd" data-table="confirmation" placeholder="Date" readonly style="background:white;cursor:pointer;" /></label>
								<input type="hidden" name="datestart" id="datestart" />
								<input type="hidden" name="dateend" id="dateend" />
								<input type="hidden" name="sortby" value="" />
								<input type="hidden" name="orderby" value="DESC" />
							</div>
							<div class="lx-add-form">
								<a href="javascript:;" class="lx-new lx-new-confirmation lx-open-popup" data-title="confirmation">+ Nouveau commande</a>
								<?php
								if($_SESSION['type'] == "worker"){
									?>
								<a href="javascript:;" class="lx-new lx-grab-confirmation">+ Ajouter commande</a>
									<?php
								}
								if($_SESSION['type'] == "moderator"){
								?>
								<a href="javascript:;" class="lx-new lx-refresh-confirmation lx-open-popup" data-title="refresh">Relancer</a>
								<a href="javascript:;" class="lx-new lx-export-confirmation lx-open-popup" data-title="exporter"><i class="fa fa-download"></i> Exporter</a>
								<?php
								}
								?>
								<a href="javascript:;" class="lx-new lx-open-popup" data-title="importer"><i class="fa fa-upload"></i> Importer</a>
								<a href="ExampleImportationColis.xlsx" class="lx-new">Examplaire</a>
								<a href="errorimport.php" class="lx-new lx-error-import" style="display:none;">Confirmationes non importés</a>
							</div>
							<div class="lx-table lx-table-confirmation">

							</div>
							<div class="lx-action-bulk">
								<label><span>Action: </span>
									<select name="statebulk">
										<option value="">Choisissez une action</option>
										<?php
										if($_SESSION['type'] == "moderator"){
										?>
										<option value="delete">Supprimer vers corbeille</option>
										<option value="deletepermenantly">Supprimer definitivement</option>
										<option value="restore">Restaurer</option>
										<?php
										}
										$back = $bdd->query("SELECT state FROM trackingstates WHERE phases LIKE '%Confirmation%' AND trash='1' ORDER BY state");
										while($row = $back->fetch()){
											?>
										<option value="<?php echo $row['state'];?>"><?php echo $row['state'];?></option>
											<?php 
										}
										?>
									</select>
								</label>
								<a href="javascript:;">Appliquer</a>
							</div>
							<?php
							$nb = 20;
							if($parametres['nbrows'] != "" AND $parametres['nbrows'] != "0"){
								$nb = $parametres['nbrows'];
							}						
							?>
							<div class="lx-action-bulk">
								<label><span>Afficher: </span>
									<select name="nbrows">
										<option value="10" <?php if($nb==10){echo "selected";}?>>10</option>
										<option value="20" <?php if($nb==20){echo "selected";}?>>20</option>
										<option value="50" <?php if($nb==50){echo "selected";}?>>50</option>
										<option value="100" <?php if($nb==100){echo "selected";}?>>100</option>
										<option value="200" <?php if($nb==200){echo "selected";}?>>200</option>
									</select>
								</label><span>lignes par page</span>
							</div>
							<?php
							$back = $bdd->query("SELECT COUNT(*) AS nb FROM commands WHERE phase='confirmation' AND trash='1'".$user);
							$row = $back->fetch();
							?>
							<div class="lx-pagination" style="<?php if($row['nb'] <= $nb){echo "display:none;";}?>">
								<?php
								$nbpages = ceil($row['nb']/$nb);
								?>
								<ul data-table="confirmation" data-state="1" data-start="0" data-nbpage="<?php echo $nb;?>" data-posts="<?php echo $row['nb'];?>">
									<li><span>Page <ins>1</ins> sur <abbr><?php echo $nbpages;?></abbr></span></li>
									<li><a href="javascript:;" class="previous disabled"><i class="fa fa-angle-left"></i></a></li>
									<li>
										<select id="pgnumber">
											<?php
											for($i=1;$i<=$nbpages;$i++){
												?>
											<option value="<?php echo ($i-1);?>"><?php echo $i;?></option>
												<?php
											}
											?>
										</select>
									</li>
									<li><a href="javascript:;" class="next <?php if($nbpages == 1){echo 'disabled';}?>"><i class="fa fa-angle-right"></i></a></li>
								</ul>
								<div class="lx-clear-fix"></div>
							</div>
							<div class="lx-clear-fix"></div>
						</div>
						<div class="lx-clear-fix"></div>
					</div>
					<div class="lx-clear-fix"></div>
				</div>
				<div class="lx-clear-fix"></div>
			</div>
			<!-- End Popup -->
			<div tabindex="0" class="lx-popup confirmation">
				<div class="lx-popup-inside">
					<div class="lx-popup-content">
						<a href="javascript:;"><i class="material-icons">close</i></a>
						<div class="lx-popup-details">
							<div class="lx-form">
								<div class="lx-form-title">
									<h3>Mise à jour commande</h3>
								</div>
								<div class="lx-add-form">
									<form action="#" method="post" id="confirmationform">
										<div class="lx-textfield lx-g2 lx-pb-0">
											<label><span>Destinataire: </span><input type="text" name="fullname" data-isnotempty="" data-message="Saisissez un destinataire!!" /></label>
										</div>
										<div class="lx-textfield lx-g2 lx-pb-0">
											<label><span>Téléphone: </span><input type="text" name="phone" data-isphone="" data-message="Ex: 06xxxxxxxx, 07xxxxxxxx ..." /></label>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-textfield lx-g2 lx-pb-0">
											<label><span>Livreur:</span>
												<select name="dlm" data-isnotempty="" data-message="Choisissez un livreur!!">
													<option value="">Choisissez un livreur</option>
													<?php
													$back = $bdd->query("SELECT id,fullname FROM users WHERE type='dlm' AND trash='1' ORDER BY fullname");
													while($row = $back->fetch()){
														?>
													<option value="<?php echo $row['id'];?>"><?php echo $row['fullname'];?></option>
														<?php 
													}
													?>
												</select>
											</label>
										</div>
										<div class="lx-textfield lx-g2 lx-pb-0">
											<label><span>Ville:</span>
												<select name="city" data-isnotempty="" data-message="Choisissez une ville!!">
													<option value="">Choisissez une ville</option>
													<?php
													$back = $bdd->query("SELECT dlm,city FROM shippingfees ORDER BY city");
													while($row = $back->fetch()){
														?>
													<option value="<?php echo $row['city'];?>" data-dlm="<?php echo $row['dlm'];?>"><?php echo $row['city'];?></option>
														<?php 
													}
													?>
												</select>
											</label>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-textfield lx-g1 lx-pb-0">
											<label><span>Addresse: </span><input type="text" name="address" data-isnotempty="" data-message="Saisissez une adresse!!" /></label>
										</div>	
										<div class="lx-clear-fix"></div>
										<div>
											<div>
												<div class="lx-textfield lx-g2 lx-pb-0">
													<label><span>Produit:</span>
														<select name="product" data-isnotempty="" data-message="Choisissez un produit!!">
															<option value="0">Choisissez un produit</option>
															<?php
															$back = $bdd->query("SELECT id,dlm,product FROM stocks WHERE trash='1' ORDER BY id");
															while($row = $back->fetch()){
																$back1 = $bdd->query("SELECT title FROM products WHERE id='".$row['product']."'");
																$row1 = $back1->fetch();
																?>
															<option value="<?php echo $row['id'];?>" data-dlm="<?php echo $row['dlm'];?>"><?php echo $row1['title'];?></option>
																<?php 
															}
															?>
														</select>
													</label>
												</div>
												<div class="lx-textfield lx-g2 lx-pb-0">
													<label><span>Quantité: </span><input type="text" name="qty" data-isnumber="" data-message="Saisissez une quantité!!" /></label>
												</div>
												<div class="lx-clear-fix"></div>
											</div>
											<a href="javascript:;" class="lx-add-other-stock">Ajouter autre produit</a>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-textfield lx-g1 lx-pb-0">
											<label><span>Prix: </span><input type="text" name="price" data-isnumber="" data-message="Saisissez un prix" /></label>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-textfield lx-g<?php if($_SESSION['type'] != "moderator"){echo "2";}else{echo "3";}?> lx-pb-0">
											<label><span>Source:</span>
												<select name="source">
													<option value="">Choisissez un source</option>
													<option value="Site">Site</option>
													<option value="WhatsApp">WhatsApp</option>
													<option value="Téléphone">Téléphone</option>
													<option value="Messenger">Messenger</option>
												</select>
											</label>
										</div>	
										<div class="lx-textfield lx-g<?php if($_SESSION['type'] != "moderator"){echo "2";}else{echo "3";}?> lx-pb-0">
											<label><span>Boutique:</span>
												<select name="store">
													<option value="">Choisissez une boutique</option>
													<?php
													$back = $bdd->query("SELECT id,name FROM stores WHERE trash='1' ORDER BY name");
													while($row = $back->fetch()){
														?>
													<option value="<?php echo $row['id'];?>"><?php echo $row['name'];?></option>
														<?php 
													}
													?>
												</select>
											</label>
										</div>	
										<div class="lx-textfield lx-g3 lx-pb-0" style="<?php if($_SESSION['type'] != "moderator"){echo "display:none;";}?>">
											<label><span>Employé:</span>
												<select name="worker">
													<option value="0">Choisissez un employé</option>
													<?php
													$back = $bdd->query("SELECT id,fullname FROM users WHERE type='worker' AND trash='1' ORDER BY fullname");
													while($row = $back->fetch()){
														?>
													<option value="<?php echo $row['id'];?>" <?php if($row['id'] == $_SESSION['id']){echo 'selected';}?>><?php echo $row['fullname'];?></option>
														<?php 
													}
													?>
												</select>
											</label>
										</div>											
										<div class="lx-clear-fix"></div>							
										<div class="lx-submit lx-g1 lx-pb-0">
											<input type="hidden" name="id" value="0" />
											<a href="javascript:;" class="">Enregistrer</a>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- End Popup -->	
			<div tabindex="0" class="lx-popup editstateconfirmation">
				<div class="lx-popup-inside">
					<div class="lx-popup-content">
						<a href="javascript:;"><i class="material-icons">close</i></a>
						<div class="lx-popup-details">
							<div class="lx-form">
								<div class="lx-form-title">
									<h3>Modifier état</h3>
								</div>
								<div class="lx-add-form">
									<form action="#" method="post" id="editstateconfirmationform">
										<div class="lx-textfield lx-g1 lx-pb-0">
											<?php
											$back = $bdd->query("SELECT state,color FROM trackingstates WHERE phases LIKE '%Confirmation%' AND trash='1' ORDER BY state");
											while($row = $back->fetch()){
												?>
											<a href="javascript:;" class="lx-coli-state-confirmation" data-state="<?php echo $row['state'];?>" style="font-weight:500;background:<?php echo $row['color'];?>;color:#FFFFFF;"><?php echo $row['state'];?></a>
												<?php
											}
											?>
											<input type="hidden" name="state" data-required="yes" /></label>
										</div>
										<div class="lx-textfield lx-g1 lx-pb-0 datereported" style="display:none;">
											<label><span>Date reporté: </span><input type="text" name="datereported" /></label>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-textfield lx-g1 lx-pb-0">
											<label><span>Commentaire: </span><textarea name="comment" /></textarea></label>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-submit lx-g1 lx-pb-0">
											<input type="hidden" name="id" value="0" />
											<a href="javascript:;" class="">Enregistrer</a>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- End Popup -->
			<div tabindex="0" class="lx-popup exporter">
				<div class="lx-popup-inside">
					<div class="lx-popup-content">
						<a href="javascript:;"><i class="material-icons">close</i></a>
						<div class="lx-popup-details">
							<div class="lx-form">
								<div class="lx-form-title">
									<h3>Exporter commandes</h3>
								</div>
								<div class="lx-add-form">
									<form action="#" method="post" id="exportform">
										<div class="lx-textfield lx-g1 lx-pb-0">
											<div class="lx-table">
												<table cellpadding="0" cellspacing="0">
													<tr>
														<td><label><input type="checkbox" name="selectallcolumns" value="selectallcolumns" /><del class="checkmark"></del></label></td>
														<td>Colonne</td>
														<td>Ordre</td>
													</tr>
													<tr>
														<td><label><input type="checkbox" name="columns" value="id" /><del class="checkmark"></del></label></td>
														<td><span>ID</span></td>
														<td><label><input type="number" name="order" min="1" value="1" /></label></td>
													</tr>
													<tr>
														<td><label><input type="checkbox" name="columns" value="code" /><del class="checkmark"></del></label></td>
														<td><span>Code</span></td>
														<td><label><input type="number" name="order" min="1" value="2" /></label></td>
													</tr>
													<tr>
														<td><label><input type="checkbox" name="columns" value="fullname" /><del class="checkmark"></del></label></td>
														<td><span>Nom complet</span></td>
														<td><label><input type="number" name="order" min="1" value="3" /></label></td>
													</tr>
													<tr>
														<td><label><input type="checkbox" name="columns" value="phone" /><del class="checkmark"></del></label></td>
														<td><span>Telephone</span></td>
														<td><label><input type="number" name="order" min="1" value="4" /></label></td>
													</tr>
													<tr>
														<td><label><input type="checkbox" name="columns" value="address" /><del class="checkmark"></del></label></td>
														<td><span>Adresse</span></td>
														<td><label><input type="number" name="order" min="1" value="5" /></label></td>
													</tr>
													<tr>
														<td><label><input type="checkbox" name="columns" value="city" /><del class="checkmark"></del></label></td>
														<td><span>Ville</span></td>
														<td><label><input type="number" name="order" min="1" value="6" /></label></td>
													</tr>
													<tr>
														<td><label><input type="checkbox" name="columns" value="product" /><del class="checkmark"></del></label></td>
														<td><span>Produit</span></td>
														<td><label><input type="number" name="order" min="1" value="7" /></label></td>
													</tr>
													<tr>
														<td><label><input type="checkbox" name="columns" value="price" /><del class="checkmark"></del></label></td>
														<td><span>Prix</span></td>
														<td><label><input type="number" name="order" min="1" value="8" /></label></td>
													</tr>
												</table>
											</div>
											<input type="hidden" name="columnsnames" value="" />
											<input type="hidden" name="columnsorder" value="" />
										</div>										
										<div class="lx-clear-fix"></div>
										<div class="lx-submit lx-g1 lx-pb-0">
											<input type="hidden" name="id" value="0" />
											<a href="javascript:;">Exporter</a>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- End Popup -->
			<div tabindex="0" class="lx-popup importer">
				<div class="lx-popup-inside">
					<div class="lx-popup-content">
						<a href="javascript:;"><i class="material-icons">close</i></a>
						<div class="lx-popup-details">
							<div class="lx-form">
								<div class="lx-form-title">
									<h3>Importer commandes</h3>
								</div>
								<div class="lx-add-form">
									<form action="#" method="post" id="importconfirmationform" enctype="multipart/form-data">
										<div class="lx-textfield lx-g1 lx-pb-0" style="<?php if($_SESSION['type'] != "moderator"){echo "display:none;";}?>">
											<label><span>Employé:</span>
												<select name="worker" id="importworker">
													<option value="0">Choisissez un employé</option>
													<?php
													$back = $bdd->query("SELECT id,fullname FROM users WHERE type='worker' AND trash='1' ORDER BY fullname");
													while($row = $back->fetch()){
														?>
													<option value="<?php echo $row['id'];?>" <?php if($row['id'] == $_SESSION['id']){echo 'selected';}?>><?php echo $row['fullname'];?></option>
														<?php 
													}
													?>
												</select>
											</label>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-textfield lx-g1 lx-pb-0">
											<div class="lx-importer">
												<input type="file" name="xlsfile" id="importconfirmation" accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" />
												<span>Choisissez un fichier (excel)</span>
											</div>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-submit lx-g1 lx-pb-0">
											<input type="hidden" name="id" value="0" />
											<a href="javascript:;">Importer</a>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- End Popup -->
			<div tabindex="0" class="lx-popup commandhistory">
				<div class="lx-popup-inside">
					<div class="lx-popup-content">
						<a href="javascript:;"><i class="material-icons">close</i></a>
						<div class="lx-popup-details">
							<div class="lx-form">
								<div class="lx-form-title">
									<h3>Historique du commande</h3>
								</div>
								<div class="lx-add-form">

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
			if($_SESSION['type'] == "moderator"){
			?>
			<!-- End Popup -->	
			<div tabindex="0" class="lx-popup refresh">
				<div class="lx-popup-inside">
					<div class="lx-popup-content">
						<a href="javascript:;"><i class="material-icons">close</i></a>
						<div class="lx-popup-details">
							<div class="lx-form">
								<div class="lx-form-title">
									<h3>Relancer les commandes vers un autre employé</h3>
								</div>
								<div class="lx-add-form">
									<form action="#" method="post" id="refreshform">
										<div class="lx-textfield lx-g1 lx-pb-0">
											<label><span>Employé:</span>
												<select name="worker" data-isnotempty="" data-message="Choisissez un employé!!">
													<option value="">Choisissez un employé</option>
													<?php
													$back = $bdd->query("SELECT id,fullname FROM users WHERE type='worker' AND trash='1' ORDER BY fullname");
													while($row = $back->fetch()){
														?>
													<option value="<?php echo $row['id'];?>"><?php echo $row['fullname'];?></option>
														<?php 
													}
													?>
												</select>
											</label>
										</div>
										<div class="lx-clear-fix"></div>
										<div class="lx-submit lx-g1 lx-pb-0">
											<input type="hidden" name="id" value="0" />
											<a href="javascript:;">Enregistrer</a>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
			}
			?>
			<!-- End Popup -->	
			<div tabindex="0" class="lx-popup deleterecord">
				<div class="lx-popup-inside">
					<div class="lx-popup-content">
						<a href="javascript:;"><i class="material-icons">close</i></a>
						<div class="lx-popup-details">
							<div class="lx-form">
								<div class="lx-form-title">
									<h3>Confirmation suppression</h3>
								</div>
								<div class="lx-add-form">
									<div class="lx-delete-box">
										<p>Voulez vous vraiment supprimer cette commande?</p>
										<a href="javascript:;" class="lx-delete-record" data-action="deleteconfirmation" data-id="">Oui</a>
										<a href="javascript:;" class="lx-cancel-delete">Non</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- JQuery Script -->
		<script src="js/jquery-1.12.4.min.js"></script>
		<!-- Popup Script -->
		<script src="js/jquery.popup.js"></script>
		<!-- Calendar Script -->
		<script src="js/moment.min.js"></script>
		<script src="js/daterangepicker.js"></script>
		<!-- Main Script -->
		<script src="js/script.js"></script>
		<script>
			$(document).ready(function(){
				loadConfirmation($(".lx-pagination ul").attr("data-state"));
			});
			$(function() {
				$('input[name="dateadd"]').daterangepicker({
					locale: {
					  format: 'DD/MM/YYYY'
					},
					ranges: {
						'Today': [moment(), moment()],
						'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
						'Last 7 Days': [moment().subtract(6, 'days'), moment()],
						'Last 30 Days': [moment().subtract(29, 'days'), moment()],
						'This Month': [moment().startOf('month'), moment().endOf('month')],
						'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
					},
					"linkedCalendars": false,
					"autoUpdateInput": false,
					"showCustomRangeLabel": false,
					"alwaysShowCalendars": true
					}, function(start, end, label) {
						$('input[name="dateadd"]').val(start.format('DD/MM/YYYY') + " - " + end.format('DD/MM/YYYY'));
						$('input[name="datestart"]').val(start.format('DD/MM/YYYY'));
						$('input[name="dateend"]').val(end.format('DD/MM/YYYY'));
						loadConfirmation($(".lx-pagination ul").attr("data-state"));
				});
				$('input[name="dateadd"]').on('cancel.daterangepicker', function(ev, picker) {
					$(this).val('');
					$('input[name="datestart"]').val('');
					$('input[name="dateend"]').val('');
					loadConfirmation($(".lx-pagination ul").attr("data-state"));
				});
				$('input[name="datereported"]').daterangepicker({
					locale: {
					  format: 'DD/MM/YYYY'
					},
					singleDatePicker: true,
					showDropdowns: true
				});
			});
		</script>
	</body>
</html>
<?php

}
?>