<?php
define('IN_PHPMPS', true);
require dirname(__FILE__) . '/include/common.php';

//$count = $db->getOne("select count(*) from {$table}info where is_check=1");
//$today_count = $db->getOne("select count(*) from {$table}info where is_check=1 and postdate>".mktime(0,0,0));
$sql = "select catid,count(*) as num from {$table}info where is_check=1 group by catid ";
$counts = $db->getAll($sql);
$info_count = array();
foreach($counts as $k=>$v) { $info_count[$v['catid']] = $v['num']; }

$flash = get_bannerpic();//焦点图
$fac   = get_fac('14');//便民信息
$links = get_link_list();//友情链接
$helps = get_index_help('5');//首页帮助
$coms  = get_index_com('12');//首页黄叶
$ads_list = ads_list();//焦点图
$cats_1 =get_cat_list('2');

$info_num    = $db->getOne("SELECT COUNT(*) FROM {$table}info");
$member_num  = $db->getOne("SELECT COUNT(*) FROM {$table}member");
$com_num     = $db->getOne("SELECT COUNT(*) FROM {$table}com");
$article_num = $db->getOne("SELECT COUNT(*) FROM {$table}article");
		
$articles   = get_index_article('9');//文章
$articles_top   = get_top_article('5');//文章
$comments   = get_new_comment('6');//最新评论信息
$new_info   = get_info('','','30','','date','30');//最新信息
$pro_info   = get_info('','','5','pro','','30');//推荐信息
$top_info   = get_info('','','9','top','','30');//置顶信息
$hot_info   = get_info('','','10','','click', '10', '','m-d');//热门信息
$thumb_info = get_info('','','8','','date','9','1');//图片信息
$new_info_1   = get_info('8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27','','10','','date','30');//最新信息
$new_info_2   = get_info('28,29,30,31,32,33,34,35,36,37','','10','','date','30');//最新信息
$new_info_3   = get_info('38,39,40,41,42,43,44,45,46,47,48,49,50,51,52,53,54,55,56,57','','10','','date','30');//最新信息
$new_info_4   = get_info('58,59,60,61,62,63,64,65,66,67,68,69,70,71,72,73,74,75,76,77,78,79,80','','10','','date','30');//最新信息
$new_info_5   = get_info('87,88,89,90,91','','10','','date','30');//最新信息
$new_info_6   = get_info('92,93,94,95','','10','','date','30');//最新信息
$seo['title'] = $CFG['webname'] .'_'.$CFG['annouce'].'_'.$CFG['weburl'].'';
$seo['keywords'] = $CFG['keywords'];
$seo['description'] = $CFG['description'];

include template('index');
?>