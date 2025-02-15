<div class="lx-main-menu">
	<a href="javascript:;" class="lx-mobile-menu-hide"><i class="material-icons">close</i></a>
		<?php
		if($settings['appname'] == "Hbabna Livraison"){
			?>
	<div class="lx-logo" style="padding:10px;margin:0px;">
		<a href="index.php"><img src="images/logo1.png" style="width:150px;" /></a>
	</div>
			<?php
		}
		else{
			?>
	<div class="lx-logo" style="display: flex; flex-direction: row; justify-content: space-evenly; align-items: center">
        <img src="images/logo3.jpg" style="width:120px;height: 110px" />
		<a href="index.php"><?php echo $settings['appname'] ;?></a>


	</div>
			<?php
		}
		?>
	<ul>
	<ul>
		<li <?php echo ($_SESSION['type']!="worker" AND $_SESSION['type']!="subdlm")?'':'style="display:none;"';?>><a href="index.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "index.php"){echo 'active';}?>"><i class="fa fa-chart-bar"></i>Statistiques</a></li>
		<li <?php echo (preg_match("#Modérateurs#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="users.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "users.php"){echo 'active';}?>"><i class="fa fa-user-tie"></i>Modérateurs</a></li>
		<li <?php echo (preg_match("#Annonces#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="notices.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "notices.php"){echo 'active';}?>"><i class="fa fa-bullhorn"></i>Announces</a></li>
		<li <?php echo (preg_match("#Villes#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="cities.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "cities.php"){echo 'active';}?>"><i class="fa fa-map-marker-alt"></i>Villes</a></li>
		<li <?php echo (preg_match("#Livreurs#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="dlm.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "dlm.php"){echo 'active';}?>"><i class="fa fa-motorcycle"></i>Livreurs</a></li>
		<li <?php echo (preg_match("#Livreurs#",$_SESSION['roles']) OR $_SESSION['type'] == "dlm")?'':'style="display:none;"';?>><a href="subdlm.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "subdlm.php"){echo 'active';}?>"><i class="fa fa-motorcycle"></i>Sous livreurs</a></li>
		<li <?php echo (preg_match("#Frais de livraison#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="shippingfees.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "shippingfees.php"){echo 'active';}?>"><i class="fa fa-hand-holding-usd"></i>Frais de livreurs</a></li>
		<li <?php echo (preg_match("#Etats#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="trackingstates.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "trackingstates.php"){echo 'active';}?>"><i class="fa fa-layer-group"></i>Etats</a></li>
		<li <?php echo (preg_match("#Clients#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="clients.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "clients.php"){echo 'active';}?>"><i class="fa fa-user-friends"></i>Clients <span class="lx-clients-notif"></span></a></li>
		<li <?php echo (preg_match("#Frais de livraison#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="clientfees.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "clientfees.php"){echo 'active';}?>"><i class="fa fa-hand-holding-usd"></i>Frais de clients</a></li>
		<li <?php echo ($_SESSION['type'] == "client")?'':'style="display:none;"';?>><a href="workers.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "workers.php"){echo 'active';}?>"><i class="fa fa-users"></i>Employés</a></li>
		<li <?php echo (preg_match("#Envois#",$_SESSION['roles']) OR $_SESSION['type'] == "client")?'':'style="display:none;"';?>><a href="shipments.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "shipments.php"){echo 'active';}?>"><i class="fa fa-shipping-fast"></i>Envois <span class="lx-shipments-notif"></span></a></li>
		<li <?php echo (preg_match("#Stocks#",$_SESSION['roles']) OR $_SESSION['type'] == "client")?'':'style="display:none;"';?>><a href="stocks.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "stocks.php"){echo 'active';}?>"><i class="fa fa-warehouse"></i>Stocks clients</a></li>
		<li <?php echo (preg_match("#Stocks#",$_SESSION['roles']) OR $_SESSION['type'] == "dlm")?'':'style="display:none;"';?>><a href="stockdlms.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "stockdlms.php"){echo 'active';}?>"><i class="fa fa-warehouse"></i>Stocks livreurs</a></li>
		<li <?php echo (preg_match("#Emballage#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="packaging.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "packaging.php"){echo 'active';}?>"><i class="fa fa-archive"></i>Emballages</a></li>
		<li <?php echo (preg_match("#Ramassage#",$_SESSION['roles']) OR $_SESSION['type'] == "client")?'':'style="display:none;"';?>><a href="ramassage.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "ramassage.php"){echo 'active';}?>"><i class="fa fa-boxes"></i>Nouvelle Commande <span class="lx-commands-notif"></span></a></li>
		<li <?php echo (preg_match("#Commandes#",$_SESSION['roles']) OR $_SESSION['type'] == "client" OR $_SESSION['type'] == "worker" OR $_SESSION['type'] == "dlm" OR $_SESSION['type'] == "subdlm")?'':'style="display:none;"';?>><a href="commands.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "commands.php"){echo 'active';}?>"><i class="fa fa-box-open"></i>Commandes <span class="lx-shipped-notif"></span></a></li>
		<li <?php echo (preg_match("#Commandes#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="commands.php?dlm=0" class="<?php echo isset($_GET['dlm'])?($_GET['dlm']=='0'?'active':''):'';?>"><i class="fa fa-box-open"></i>Commandes sans livreur</a></li>
		<li <?php echo (preg_match("#Commandes#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="bs.php" class="<?php if(basename($_SERVER['PHP_SELF']) == "bs.php"){echo 'active';}?>"><i class="fa fa-box-open"></i>Affectation commandes</a></li>
		<li <?php echo (preg_match("#Commandes#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="commands.php?dateupdatestart=<?php echo date("d/m/Y");?>&dateupdateend=<?php echo date("d/m/Y");?>&treated=off" class="<?php echo isset($_GET['dateupdateend'])?($_GET['dateupdateend']==date("d/m/Y")?'active':''):'';?>"><i class="fa fa-box-open"></i>Commandes traité aujourd'hui <span class="lx-today-notif"></span></a></li>
		<?php
		if($settings['sepdelivered'] == "1"){
			?>
		<li <?php echo (preg_match("#Commandes#",$_SESSION['roles']) OR $_SESSION['type'] == "client" OR $_SESSION['type'] == "dlm" OR $_SESSION['type'] == "subdlm")?'':'style="display:none;"';?>><a href="commands.php?action=loadcmdencours" class="<?php echo isset($_GET['action'])?($_GET['action']=='loadcmdencours'?'active':''):'';?>"><i class="fa fa-box-open"></i>Commandes en cours</a></li>
		<li <?php echo (preg_match("#Commandes#",$_SESSION['roles']) OR $_SESSION['type'] == "client" OR $_SESSION['type'] == "dlm" OR $_SESSION['type'] == "subdlm")?'':'style="display:none;"';?>><a href="commands.php?action=loadcmddelivered" class="<?php echo isset($_GET['action'])?($_GET['action']=='loadcmddelivered'?'active':''):'';?>"><i class="fa fa-box-open"></i>Commandes livrées</a></li>
		<li <?php echo (preg_match("#Commandes#",$_SESSION['roles']) OR $_SESSION['type'] == "client" OR $_SESSION['type'] == "dlm" OR $_SESSION['type'] == "subdlm")?'':'style="display:none;"';?>><a href="commands.php?action=loadcmdfailed" class="<?php echo isset($_GET['action'])?($_GET['action']=='loadcmdfailed'?'active':''):'';?>"><i class="fa fa-box-open"></i>Commandes echouées</a></li>
			<?php
		}
		?>
		<li <?php echo (preg_match("#BLS#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="bls.php?type=BRA" class="<?php if(preg_match("#(BRA)#",$_SERVER['REQUEST_URI'])){echo 'active';}?>"><i class="fa fa-file-alt"></i>Bon de ramassage <span class="lx-bra-notif"></span></a></li>
		<li <?php echo (preg_match("#BLS#",$_SESSION['roles']) OR $_SESSION['type'] == "client" OR $_SESSION['type'] == "dlm")?'':'style="display:none;"';?>><a href="bls.php?type=BL" class="<?php if(preg_match("#(BL)#",$_SERVER['REQUEST_URI'])){echo 'active';}?>"><i class="fa fa-file-alt"></i>Bon de livraison</a></li>
		<li <?php echo (preg_match("#BLS#",$_SESSION['roles']) OR $_SESSION['type'] == "client")?'':'style="display:none;"';?>><a href="bls.php?type=BR" class="<?php if(preg_match("#(BR)#",$_SERVER['REQUEST_URI'])){echo 'active';}?>"><i class="fa fa-file-alt"></i>Bon de retour clients</a></li>
		<li <?php echo (preg_match("#BLS#",$_SESSION['roles']) OR $_SESSION['type'] == "dlm")?'':'style="display:none;"';?>><a href="bls.php?type=BRL" class="<?php if(preg_match("#(BRL)#",$_SERVER['REQUEST_URI'])){echo 'active';}?>"><i class="fa fa-file-alt"></i>Bon de retour livreurs</a></li>
		<li <?php echo (preg_match("#Factures#",$_SESSION['roles']) OR $_SESSION['type'] == "client")?'':'style="display:none;"';?>><a href="factures.php?type=client" class="<?php if(preg_match("#client#",$_SERVER['REQUEST_URI'])){echo 'active';}?>"><i class="fa fa-file-invoice-dollar"></i>Factures clients <span class="lx-fctclient-notif"></span></a></li>
		<li <?php echo (preg_match("#Factures#",$_SESSION['roles']) OR $_SESSION['type'] == "dlm")?'':'style="display:none;"';?>><a href="factures.php?type=dlm" class="<?php if(preg_match("#dlm#",$_SERVER['REQUEST_URI'])){echo 'active';}?>"><i class="fa fa-file-invoice-dollar"></i>Factures livreurs <span class="lx-fctdlm-notif"></span></a></li>
		<li <?php echo (preg_match("#Dépences#",$_SESSION['roles']))?'':'style="display:none;"';?>><a href="expenses.php" class="<?php if(preg_match("#expenses#",$_SERVER['REQUEST_URI'])){echo 'active';}?>"><i class="fa fa-funnel-dollar"></i>Dépences</a></li>
		<li <?php echo (preg_match("#Réclamations#",$_SESSION['roles']) OR $_SESSION['type'] == "client" OR $_SESSION['type'] == "worker")?'':'style="display:none;"';?>><a href="reclamations.php" class="<?php if(preg_match("#reclamations#",$_SERVER['REQUEST_URI'])){echo 'active';}?>"><i class="fa fa-headset"></i>Réclamations <span class="lx-reclamation-notif"></span></a></li>
	</ul>
	</ul>
</div>