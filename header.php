<div class="lx-header-content">
	<a href="javascript:;" class="lx-mobile-menu"><i class="material-icons">menu</i></a>
	<div class="lx-header-admin">
		<ul>
			<li>
				<img src="uploads/cropped_<?php echo $_SESSION['picture'];?>" />
				<div class="lx-account-settings">
					<div>
						<strong><?php echo $_SESSION['fullname'];?></strong>
						<p><?php echo $_SESSION['email'];?></p>
					</div>
					<a href="account.php"><i class="fa fa-user"></i> Mon profile</a>
					<a href="account.php"><i class="fa fa-lock"></i> Changer mot de passe</a>
					<a href="settings.php"><i class="fa fa-cog"></i> Paramétres</a>
					<?php
					if($_SESSION['type'] == "moderator"){
					?>
					<a href="smsdevices.php"><i class="fa fa-cog"></i> Appareils SMS</a>
					<a href="smsmodels.php"><i class="fa fa-cog"></i> Modèles SMS</a>
					<?php
					}
					?>
					<a href="disconnect.php"><i class="fa fa-power-off"></i> Déconnexion</a>
				</div>
			</li>
			<div class="lx-clear-fix"></div>
		</ul>
		<div class="lx-clear-fix"></div>
	</div>
	<div class="lx-clear-fix"></div>
</div>
<div class="lx-clear-fix"></div>
<input type="hidden" id="appname" value="<?php echo $settings['appname'];?>" />
<input type="hidden" id="requirednote" value="<?php echo $settings['requirednote'];?>" />