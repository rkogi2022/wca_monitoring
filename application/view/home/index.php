<style>
  @font-face {
    font-family: ArchivoBlack;
    src: url("<?php echo URL; ?>fonts/ArchivoBlack-Regular.ttf");
  }

</style>

<link href="<?php echo URL; ?>css/home.css" rel="stylesheet">
<link href="<?php echo URL; ?>css/styles.css" rel="stylesheet">
<div class="grey-bc">
  <div class="container">

   
    <div class="card" style="background-color:#05545a;" 
           onClick="to_url('<?php echo URL . 'vsw/index'; ?>')">
        <b style="color: #fff; margin-left:3rem; font-family: ArchivoBlack; font-size:20px;">VSW HOUSEHOLD SURVEY</b>
    </div>
 

  
    <div class="card" style="background-color:#20253a;" 
           onClick="to_url('<?php echo URL . 'mmsadherence/index'; ?>')">
        <b style="color: #fff; margin-left:3rem; font-family: ArchivoBlack; font-size:20px;">MMS PW ADHERENCE</b>
    </div>
   

     
    <div class="card" style="background-color:#e600a0;" 
           onClick="to_url('<?php echo URL . 'mmssitesupervision/index'; ?>')">
        <b style="color: #fff; margin-left:3rem; font-family: ArchivoBlack; font-size:20px;">MMS PILOT SITE SUPERVISION</b>
    </div>
    
            <div class="card" style="background-color:#d5f4f7;" 
           onClick="to_url('<?php echo URL . 'quaterlymonitoring/index'; ?>')">
        <b style="color: #20253a; margin-left:3rem; font-family: ArchivoBlack; font-size:20px;">SFS MONITORING TOOL</b>
      </div>

  </div>
</div>

<script src="<?php echo URL; ?>js/utils.js"></script>
