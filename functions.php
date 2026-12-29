<?php
if(!defined("ABSPATH"))exit;
define("ENSEYAB_VER","1.2.0");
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
  "coworking"=>array("المكاتب المشتركة","tpl-coworking.php"),
  "coworking-request"=>array("طلب استئجار مكتب","tpl-coworking-request.php")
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
  <tr><th>بريد استقبال طلبات المكاتب (مسؤول العقارات)</th><td><input name="enseyab_office_mail" value="<?php echo esc_attr(get_option("enseyab_office_mail","reale_state@enseyab.net"));?>" class="regular-text" dir="ltr"></td></tr>
  <tr><th>بريد استقبال طلبات التواصل وطلب الخدمة (المبيعات)</th><td><input name="enseyab_mail" value="<?php echo esc_attr(get_option("enseyab_mail","sales@enseyab.net"));?>" class="regular-text" dir="ltr"></td></tr>
  </table><?php submit_button();?></form></div><?php }); });
add_action("admin_init",function(){
  register_setting("enseyab","enseyab_gtm_id",array("sanitize_callback"=>function($v){$v=strtoupper(trim($v));return preg_match("/^GTM-[A-Z0-9]{4,12}$/",$v)?$v:"";}));
  register_setting("enseyab","enseyab_ga_id",array("sanitize_callback"=>function($v){$v=strtoupper(trim($v));return preg_match("/^(G|UA|GTM)-[A-Z0-9\-]{3,20}$/",$v)?$v:"";}));
  register_setting("enseyab","enseyab_webhook",array("sanitize_callback"=>function($v){$v=esc_url_raw(trim($v));return strpos($v,"https://")===0?$v:"";}));
  register_setting("enseyab","enseyab_office_mail",array("sanitize_callback"=>function($v){$v=sanitize_email(trim($v));return $v?$v:"reale_state@enseyab.net";}));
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
  "coworking"=>"المكاتب المشتركة",
  "coworking-request"=>"طلب استئجار مكتب"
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
/* ---------- office rental request (direct email, no webhook) ---------- */
function ens_office($d){
  $name_re="/^[\p{Arabic}a-zA-Z0-9\s.\-&'()]+$/u";
  $g=function($k)use($d){return isset($d[$k])&&is_string($d[$k])?trim(wp_strip_all_tags($d[$k])):"";};
  $bad=function($m){return new WP_REST_Response(array("ok"=>false,"error"=>$m),422);};
  $name=$g("name");$phone=$g("phone");$period=$g("period");$months=(int)$g("months");$start=$g("start");$offices=(int)$g("offices");
  if($offices<1||$offices>10)return $bad("offices");
  if(mb_strlen($name)<2||mb_strlen($name)>60||!preg_match($name_re,$name))return $bad("name");
  if(!preg_match("/^\d{9,10}$/",$phone))return $bad("phone");
  if($period!=="شهري"&&$period!=="سنوي")return $bad("period");
  if($period==="سنوي")$months=12;
  elseif($months<1||$months>11)return $bad("months");
  $dt=DateTime::createFromFormat("Y-m-d",$start,new DateTimeZone("Asia/Riyadh"));
  $err=DateTime::getLastErrors();
  if(!$dt||($err&&($err["warning_count"]||$err["error_count"]))||$dt->format("Y-m-d")!==$start)return $bad("start");
  $today=new DateTime("today",new DateTimeZone("Asia/Riyadh"));$dt->setTime(0,0);
  $max=clone $today;$max->modify("+2 years");
  if($dt<$today||$dt>$max)return $bad("start");
  $to=get_option("enseyab_office_mail","reale_state@enseyab.net");if(!is_email($to))$to="reale_state@enseyab.net";
  $end=clone $dt;$end->modify("+".$months." months");
  $e=function($v){return esc_html($v);};
  $unit=$period==="سنوي"?670:680;$sum=$unit*$offices*$months;
  $rows=array("الاسم"=>$name,"رقم الجوال"=>$phone,"نوع الإيجار"=>($period==="سنوي"?"سنوي":"شهري"),"عدد المكاتب"=>$offices,"سعر المكتب شهرياً"=>number_format($unit)." ريال","الإجمالي التقديري"=>number_format($sum)." ريال (".$offices." × ".$months." شهر × ".number_format($unit).")","المدة"=>($months===12?"12 شهراً (سنة كاملة)":$months." ".($months===1?"شهر":($months<=10?"أشهر":"شهراً"))),"تاريخ الاستئجار المقترح"=>$dt->format("Y-m-d"),"تاريخ الانتهاء التقريبي"=>$end->format("Y-m-d"));
  $tr="";foreach($rows as $k=>$v){$val=$k==="رقم الجوال"?'<a href="tel:+966'.esc_attr(ltrim($phone,"0")).'" dir="ltr" style="color:#064734;text-decoration:none">'.$e($v).'</a>':$e($v);$tr.='<tr><td style="padding:12px 16px;background:#EAF4F5;color:#064734;font-weight:bold;width:38%;border-bottom:1px solid #ffffff">'.$e($k).'</td><td style="padding:12px 16px;border-bottom:1px solid #EAF4F5;color:#1c2b27">'.$val.'</td></tr>';}
  $wa="https://wa.me/966".ltrim($phone,"0");
  $html='<!doctype html><html dir="rtl" lang="ar"><head><meta charset="utf-8"></head><body style="margin:0;padding:24px;background:#f3f7f6;font-family:Tahoma,Arial,sans-serif" dir="rtl"><table role="presentation" width="100%" style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #dcebe6" dir="rtl"><tr><td style="background:#064734;color:#ffffff;padding:22px 24px"><div style="font-size:13px;color:#CFF433;margin-bottom:6px">من الموقع الإلكتروني - انسياب لنظم وتقنية المعلومات</div><div style="font-size:20px;font-weight:bold">طلب استئجار مكتب جديد</div></td></tr><tr><td style="padding:22px 24px 8px;color:#1c2b27;font-size:15px;line-height:1.9">إلى مسؤول العقارات، وصلك طلب استئجار جديد عبر صفحة المكاتب المشتركة في الموقع. التفاصيل:</td></tr><tr><td style="padding:8px 24px 18px"><table role="presentation" width="100%" style="border-collapse:collapse;border:1px solid #EAF4F5;border-radius:10px;font-size:15px" dir="rtl">'.$tr.'</table></td></tr><tr><td style="padding:0 24px 24px"><a href="tel:+966'.esc_attr(ltrim($phone,"0")).'" style="display:inline-block;background:#064734;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:12px;font-weight:bold;margin-left:8px">اتصال بالعميل</a><a href="'.esc_url($wa).'" style="display:inline-block;background:#4AB168;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:12px;font-weight:bold">مراسلة عبر الجوال</a></td></tr><tr><td style="padding:14px 24px;background:#EAF4F5;color:#5b6b66;font-size:12px">أُرسل تلقائياً من '.esc_html(home_url("/")).' بتاريخ '.esc_html(wp_date("Y-m-d H:i",null,new DateTimeZone("Asia/Riyadh"))).' (توقيت الرياض)</td></tr></table></body></html>';
  $text="طلب استئجار مكتب جديد\n";foreach($rows as $k=>$v)$text.=$k.": ".$v."\n";
  $subj="[من الموقع الإلكتروني] طلب استئجار مكتب: ".$name." - ".$offices." مكتب - ".$rows["المدة"]." - ".$dt->format("Y-m-d");
  $cb=function($mail)use($text){$mail->AltBody=$text;};add_action("phpmailer_init",$cb);
  $sent=wp_mail($to,$subj,$html,array("Content-Type: text/html; charset=UTF-8"));
  remove_action("phpmailer_init",$cb);
  return new WP_REST_Response(array("ok"=>(bool)$sent),$sent?200:500);
}
function ens_lead(WP_REST_Request $r){
  $d=$r->get_json_params();if(!is_array($d))return new WP_REST_Response(array("ok"=>false),400);
  if(!empty($d["website"]))return new WP_REST_Response(array("ok"=>true),200); // honeypot
  $ip=isset($_SERVER["REMOTE_ADDR"])?sanitize_text_field(wp_unslash($_SERVER["REMOTE_ADDR"])):"x";
  $k="ens_rl_".md5($ip);$n=(int)get_transient($k);
  if($n>=5)return new WP_REST_Response(array("ok"=>false,"error"=>"rate"),429);
  set_transient($k,$n+1,10*MINUTE_IN_SECONDS);
  if(($d["kind"]??"")==="office")return ens_office($d);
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
  $hook=get_option("enseyab_webhook","");
  if($hook){wp_remote_post($hook,array("timeout"=>8,"headers"=>array("Content-Type"=>"application/json"),"body"=>wp_json_encode($payload)));}
  $to=get_option("enseyab_mail","sales@enseyab.net");if(!is_email($to))$to="sales@enseyab.net";
  $isreq=$kind==="request";
  $lab=array("name"=>"الاسم","title"=>"المنصب الوظيفي","org"=>"الجهة","field"=>"مجال الجهة","etype"=>"نوع الجهة","service"=>"الخدمة المطلوبة","topic"=>"موضوع الرسالة","email"=>"البريد الإلكتروني","phone"=>"رقم الجوال","msg"=>($isreq?"وصف الاحتياج":"نص الرسالة"));
  $order=$isreq?array("name","title","org","field","etype","service","phone","email","msg"):array("name","org","topic","phone","email","msg");
  $rows=array();foreach($order as $k5){if($f[$k5]!=="")$rows[$lab[$k5]]=$f[$k5];}
  $tr="";foreach($rows as $k6=>$v6){
    if($k6==="رقم الجوال")$val='<a href="tel:+966'.esc_attr(ltrim($v6,"0")).'" dir="ltr" style="color:#064734;text-decoration:none;font-weight:bold">'.esc_html($v6).'</a>';
    elseif($k6==="البريد الإلكتروني")$val='<a href="mailto:'.esc_attr($v6).'" dir="ltr" style="color:#064734;text-decoration:none">'.esc_html($v6).'</a>';
    else $val=nl2br(esc_html($v6));
    $tr.='<tr><td style="padding:12px 16px;background:#EAF4F5;color:#064734;font-weight:bold;width:32%;vertical-align:top;border-bottom:1px solid #ffffff">'.esc_html($k6).'</td><td style="padding:12px 16px;border-bottom:1px solid #EAF4F5;color:#1c2b27;line-height:1.8">'.$val.'</td></tr>';}
  $head=$isreq?"طلب خدمة جديد":"رسالة تواصل جديدة";
  $intro=$isreq?"إلى فريق المبيعات، وصلكم طلب خدمة جديد عبر نموذج «طلب خدمة» في الموقع الإلكتروني. تفاصيل التعبئة:":"إلى فريق المبيعات، وصلتكم رسالة جديدة عبر نموذج «تواصل معنا» في الموقع الإلكتروني. تفاصيل التعبئة:";
  $btn='<a href="mailto:'.esc_attr($f["email"]).'" style="display:inline-block;background:#064734;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:12px;font-weight:bold;margin-left:8px">الرد بالبريد</a><a href="tel:+966'.esc_attr(ltrim($f["phone"],"0")).'" style="display:inline-block;background:#4AB168;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:12px;font-weight:bold">اتصال بالعميل</a>';
  $html='<!doctype html><html dir="rtl" lang="ar"><head><meta charset="utf-8"></head><body style="margin:0;padding:24px;background:#f3f7f6;font-family:Tahoma,Arial,sans-serif" dir="rtl"><table role="presentation" width="100%" style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #dcebe6" dir="rtl"><tr><td style="background:#064734;color:#ffffff;padding:22px 24px"><div style="font-size:13px;color:#CFF433;margin-bottom:6px">من الموقع الإلكتروني - انسياب لنظم وتقنية المعلومات</div><div style="font-size:20px;font-weight:bold">'.esc_html($head).'</div></td></tr><tr><td style="padding:22px 24px 8px;color:#1c2b27;font-size:15px;line-height:1.9">'.esc_html($intro).'</td></tr><tr><td style="padding:8px 24px 18px"><table role="presentation" width="100%" style="border-collapse:collapse;border:1px solid #EAF4F5;font-size:15px" dir="rtl">'.$tr.'</table></td></tr><tr><td style="padding:0 24px 24px">'.$btn.'</td></tr><tr><td style="padding:14px 24px;background:#EAF4F5;color:#5b6b66;font-size:12px">أُرسل تلقائياً من '.esc_html(home_url("/")).' بتاريخ '.esc_html(wp_date("Y-m-d H:i",null,new DateTimeZone("Asia/Riyadh"))).' (توقيت الرياض)</td></tr></table></body></html>';
  $text=$head." (من الموقع الإلكتروني)\n";foreach($rows as $k7=>$v7)$text.=$k7.": ".$v7."\n";
  $subj="[من الموقع الإلكتروني] ".$head." - ".$f["name"].($isreq&&$f["service"]!==""?" - ".$f["service"]:(!$isreq&&$f["topic"]!==""?" - ".$f["topic"]:""));
  $cb=function($mail)use($text){$mail->AltBody=$text;};add_action("phpmailer_init",$cb);
  $headers=array("Content-Type: text/html; charset=UTF-8","Reply-To: ".$f["name"]." <".$f["email"].">");
  $sent=wp_mail($to,$subj,$html,$headers);
  remove_action("phpmailer_init",$cb);
  return new WP_REST_Response(array("ok"=>(bool)$sent),$sent?200:500);
}
