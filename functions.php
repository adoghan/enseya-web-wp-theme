<?php
if(!defined("ABSPATH"))exit;
define("ENSEYAB_VER","1.1.0");
function ens_asset($f){return get_template_directory_uri()."/assets/".$f;}
function ens_url($slug){return $slug===""?home_url("/"):home_url("/".$slug."/");}
/* ---------- pages ---------- */
function ens_pages(){return array(
  "home"=>array("الرئيسية","tpl-index.php"),
  "about"=>array("عن الشركة","tpl-about.php"),
  "products"=>array("المنتجات","tpl-products.php"),
  "contact"=>array("تواصل معنا","tpl-contact.php"),
  "request"=>array("طلب خدمة","tpl-request.php"),
  "privacy"=>array("سياسة الخصوصية","tpl-privacy.php"),
  "terms"=>array("الشروط والأحكام","tpl-terms.php"),
  "service-digital"=>array("التحول الرقمي وإدارة المشاريع","tpl-service-digital.php"),
  "service-consulting"=>array("الاستشارات التقنية","tpl-service-consulting.php"),
  "service-infrastructure"=>array("تطوير البنية التحتية","tpl-service-infrastructure.php"),
  "service-ai"=>array("السكرتير الذكي","tpl-service-ai.php"),
  "coworking"=>array("المكاتب المشتركة","tpl-coworking.php")
);}
function ens_setup_pages(){
  $front=0;
  foreach(ens_pages() as $slug=>$d){
    $s=$slug==="home"?"home":$slug;
    $ex=get_page_by_path($s);
    if($ex){$id=$ex->ID;}
    else{$id=wp_insert_post(array("post_type"=>"page","post_status"=>"publish","post_title"=>$d[0],"post_name"=>$s,"post_content"=>""));}
    if($id&&!is_wp_error($id)){update_post_meta($id,"_wp_page_template",$d[1]);if($slug==="home")$front=$id;}
  }
  if($front){update_option("show_on_front","page");update_option("page_on_front",$front);}
  flush_rewrite_rules();
}
add_action("after_switch_theme","ens_setup_pages");
add_action("admin_init",function(){if(get_option("enseyab_ver")!==ENSEYAB_VER){ens_setup_pages();update_option("enseyab_ver",ENSEYAB_VER);}});
/* ---------- settings ---------- */
add_action("admin_menu",function(){add_options_page("إعدادات انسياب","إعدادات انسياب","manage_options","enseyab",function(){
  if(!current_user_can("manage_options"))return;?>
  <div class="wrap"><h1>إعدادات انسياب</h1><form method="post" action="options.php"><?php settings_fields("enseyab");?>
  <table class="form-table">
  <tr><th>معرّف Google Tag Manager (GTM-XXXX)</th><td><input name="enseyab_gtm_id" value="<?php echo esc_attr(get_option("enseyab_gtm_id","GTM-M25WFJSP"));?>" class="regular-text" dir="ltr"></td></tr>
  <tr><th>رقم Google Analytics (G-XXXX)</th><td><input name="enseyab_ga_id" value="<?php echo esc_attr(get_option("enseyab_ga_id",""));?>" class="regular-text" dir="ltr"></td></tr>
  <tr><th>رابط ويب هوك n8n لاستقبال الطلبات</th><td><input name="enseyab_webhook" value="<?php echo esc_attr(get_option("enseyab_webhook",""));?>" class="large-text" dir="ltr"></td></tr>
  <tr><th>بريد استقبال الطلبات (احتياطي)</th><td><input name="enseyab_mail" value="<?php echo esc_attr(get_option("enseyab_mail",""));?>" class="regular-text" dir="ltr"></td></tr>
  </table><?php submit_button();?></form></div><?php }); });
add_action("admin_init",function(){
  register_setting("enseyab","enseyab_gtm_id",array("sanitize_callback"=>function($v){$v=strtoupper(trim($v));return preg_match("/^GTM-[A-Z0-9]{4,12}$/",$v)?$v:"";}));
  register_setting("enseyab","enseyab_ga_id",array("sanitize_callback"=>function($v){$v=strtoupper(trim($v));return preg_match("/^(G|UA|GTM)-[A-Z0-9\-]{3,20}$/",$v)?$v:"";}));
  register_setting("enseyab","enseyab_webhook",array("sanitize_callback"=>function($v){$v=esc_url_raw(trim($v));return strpos($v,"https://")===0?$v:"";}));
  register_setting("enseyab","enseyab_mail",array("sanitize_callback"=>"sanitize_email"));
});
/* ---------- GTM ---------- */
function ens_gtm_id(){$v=get_option("enseyab_gtm_id","GTM-M25WFJSP");return preg_match("/^GTM-[A-Z0-9]{4,12}$/",(string)$v)?$v:"";}
add_action("wp_head",function(){$id=ens_gtm_id();if(!$id)return;echo "<script>window.dataLayer=window.dataLayer||[];window.dataLayer.push({'gtm.start':new Date().getTime(),event:'gtm.js'});</script><script async src=\"https://www.googletagmanager.com/gtm.js?id=".esc_attr($id)."\"></script>\n";},1);
function ens_gtm_noscript(){$id=ens_gtm_id();if(!$id)return;echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id='.esc_attr($id).'" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';}
/* ---------- editable content ---------- */
function ens_names(){return array(
  "index"=>"الرئيسية",
  "about"=>"عن الشركة",
  "products"=>"المنتجات",
  "contact"=>"تواصل معنا",
  "request"=>"طلب خدمة",
  "privacy"=>"سياسة الخصوصية",
  "terms"=>"الشروط والأحكام",
  "service-digital"=>"التحول الرقمي وإدارة المشاريع",
  "service-consulting"=>"الاستشارات التقنية",
  "service-infrastructure"=>"تطوير البنية التحتية",
  "service-ai"=>"السكرتير الذكي",
  "coworking"=>"المكاتب المشتركة"
);}
function ens_c(){static $c=null;if($c===null){$c=get_option("enseyab_content",array());if(!is_array($c))$c=array();}return $c;}
function ens_def(){static $d=null;if($d===null){$d=include get_template_directory()."/content-defaults.php";if(!is_array($d))$d=array();}return $d;}
function ens_ar($k){$c=ens_c();$d=ens_def();if(isset($c[$k]["ar"])&&$c[$k]["ar"]!=="")return $c[$k]["ar"];return isset($d[$k])?$d[$k][1]:"";}
function ens_t($k){echo esc_html(ens_ar($k));}
function ens_en_map(){$c=ens_c();$d=ens_def();$m=array();foreach($d as $k=>$v){$ar=ens_ar($k);$en=(isset($c[$k]["en"])&&$c[$k]["en"]!=="")?$c[$k]["en"]:$v[2];if($en!==""&&($ar!==$v[1]||$en!==$v[2]))$m[trim(preg_replace("/\s+/u"," ",$ar))]=$en;}return $m;}
add_action("admin_menu",function(){add_menu_page("محتوى الموقع","محتوى الموقع","manage_options","enseyab-content","ens_content_page","dashicons-edit",30);});
function ens_content_page(){
  if(!current_user_can("manage_options"))return;
  $d=ens_def();$names=ens_names();
  $cur=isset($_GET["pg"])?sanitize_key(wp_unslash($_GET["pg"])):"index";
  if(!isset($names[$cur]))$cur="index";
  echo '<div class="wrap" dir="rtl"><h1>محتوى الموقع</h1>';
  if(isset($_SERVER["REQUEST_METHOD"])&&$_SERVER["REQUEST_METHOD"]==="POST"&&isset($_POST["ens_save"])){
    check_admin_referer("ens_content_".$cur);
    $c=get_option("enseyab_content",array());if(!is_array($c))$c=array();
    $in=(isset($_POST["c"])&&is_array($_POST["c"]))?wp_unslash($_POST["c"]):array();
    foreach($d as $k=>$v){
      if($v[0]!==$cur)continue;
      $ar=(isset($in[$k]["ar"])&&is_string($in[$k]["ar"]))?mb_substr(trim(preg_replace("/\s+/u"," ",sanitize_textarea_field($in[$k]["ar"]))),0,2000):$v[1];
      $en=(isset($in[$k]["en"])&&is_string($in[$k]["en"]))?mb_substr(trim(preg_replace("/\s+/u"," ",sanitize_textarea_field($in[$k]["en"]))),0,2000):$v[2];
      $row=array();
      if($ar!==""&&$ar!==$v[1])$row["ar"]=$ar;
      if($en!==""&&$en!==$v[2])$row["en"]=$en;
      if($row)$c[$k]=$row;else unset($c[$k]);
    }
    update_option("enseyab_content",$c,false);
    echo '<div class="notice notice-success"><p>تم الحفظ. إن كان عندك إضافة كاش فامسح الكاش ليظهر التغيير.</p></div>';
  }
  $c=get_option("enseyab_content",array());if(!is_array($c))$c=array();
  echo '<h2 class="nav-tab-wrapper">';
  foreach($names as $n=>$t){echo '<a class="nav-tab'.($n===$cur?' nav-tab-active':'').'" href="'.esc_url(admin_url("admin.php?page=enseyab-content&pg=".$n)).'">'.esc_html($t).'</a>';}
  echo '</h2><p>عدّل النص العربي وترجمته الإنجليزية. اترك الحقل كما هو لإبقاء النص الأصلي، وافرغه للرجوع إليه.</p>';
  echo '<form method="post">';wp_nonce_field("ens_content_".$cur);
  echo '<table class="widefat striped"><thead><tr><th style="width:50%">العربية</th><th style="width:50%" dir="ltr">English</th></tr></thead><tbody>';
  foreach($d as $k=>$v){
    if($v[0]!==$cur)continue;
    $ar=isset($c[$k]["ar"])?$c[$k]["ar"]:$v[1];
    $en=isset($c[$k]["en"])?$c[$k]["en"]:$v[2];
    $long=mb_strlen($v[1])>70||mb_strlen($en)>70;
    $f=function($nm,$val,$dir)use($long){
      if($long)return '<textarea name="'.esc_attr($nm).'" rows="3" class="large-text" dir="'.$dir.'">'.esc_textarea($val).'</textarea>';
      return '<input type="text" name="'.esc_attr($nm).'" value="'.esc_attr($val).'" class="large-text" dir="'.$dir.'">';
    };
    echo '<tr><td>'.$f("c[$k][ar]",$ar,"rtl").'</td><td>';
    if($v[2]!==""||preg_match("/[\x{0600}-\x{06FF}]/u",$v[1]))echo $f("c[$k][en]",$en,"ltr");
    echo '</td></tr>';
  }
  echo '</tbody></table><p><button class="button button-primary" name="ens_save" value="1">حفظ التغييرات</button></p></form></div>';
}
/* ---------- lead endpoint ---------- */
add_action("rest_api_init",function(){register_rest_route("enseyab/v1","/lead",array("methods"=>"POST","permission_callback"=>"__return_true","callback"=>"ens_lead"));});
function ens_lead(WP_REST_Request $r){
  $d=$r->get_json_params();if(!is_array($d))return new WP_REST_Response(array("ok"=>false),400);
  if(!empty($d["website"]))return new WP_REST_Response(array("ok"=>true),200); // honeypot
  $ip=isset($_SERVER["REMOTE_ADDR"])?sanitize_text_field(wp_unslash($_SERVER["REMOTE_ADDR"])):"x";
  $k="ens_rl_".md5($ip);$n=(int)get_transient($k);
  if($n>=5)return new WP_REST_Response(array("ok"=>false,"error"=>"rate"),429);
  set_transient($k,$n+1,10*MINUTE_IN_SECONDS);
  $kind=($d["kind"]??"")==="request"?"request":"contact";
  $name_re="/^[\p{Arabic}a-zA-Z0-9\s.\-&'()]+$/u";
  $txt_re="/^[\p{Arabic}a-zA-Z0-9\s.,،؛؟?!:\-()@\/'\"%+_]+$/u";
  $get=function($k)use($d){return isset($d[$k])&&is_string($d[$k])?trim(wp_strip_all_tags($d[$k])):"";};
  $f=array();foreach(array("name","org","title","field","email","phone","topic","etype","service","msg") as $k2)$f[$k2]=$get($k2);
  $bad=function($m){return new WP_REST_Response(array("ok"=>false,"error"=>$m),422);};
  $raw=isset($d["msg"])&&is_string($d["msg"])?$d["msg"]:"";if(preg_match('/[<>{}\[\];$`|\\\\]/',$raw))return $bad("msg");
  if(mb_strlen($f["name"])<2||!preg_match($name_re,$f["name"]))return $bad("name");
  if(mb_strlen($f["org"])<2||!preg_match($name_re,$f["org"]))return $bad("org");
  if(!is_email($f["email"]))return $bad("email");
  if(!preg_match("/^\d{9,10}$/",$f["phone"]))return $bad("phone");
  $min=$kind==="request"?10:5;
  if(mb_strlen($f["msg"])<$min||mb_strlen($f["msg"])>3000||!preg_match($txt_re,$f["msg"]))return $bad("msg");
  if($kind==="request"){foreach(array("title","field") as $x){if(mb_strlen($f[$x])<2||!preg_match($name_re,$f[$x]))return $bad($x);}if($f["etype"]===""||$f["service"]==="")return $bad("select");}
  else{if($f["topic"]==="")return $bad("topic");}
  $payload=array("kind"=>$kind,"submitted_at"=>gmdate("c"),"source"=>home_url("/"))+$f;
  $hook=get_option("enseyab_webhook","");$sent=false;
  if($hook){$res=wp_remote_post($hook,array("timeout"=>10,"headers"=>array("Content-Type"=>"application/json"),"body"=>wp_json_encode($payload)));$sent=!is_wp_error($res)&&wp_remote_retrieve_response_code($res)<300;}
  if(!$sent){$to=get_option("enseyab_mail","")?:get_option("admin_email");$body="";foreach($payload as $k3=>$v3)$body.=$k3.": ".$v3."\n";$sent=wp_mail($to,($kind==="request"?"طلب خدمة جديد":"رسالة تواصل جديدة"),$body);}
  return new WP_REST_Response(array("ok"=>(bool)$sent),$sent?200:500);
}
