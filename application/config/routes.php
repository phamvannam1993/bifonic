<?php
defined('BASEPATH') or exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Home/index';
$route['champions'] = 'Home/champions';
$route['champion/detail'] = 'Home/championDetail';
$route['champions/(:any)/build'] = 'Home/build/$1';
$route['champions/(:any)/build/(:any)'] = 'Home/buildRole/$1/$2';
$route['champions/(:any)/aram'] = 'Home/aram/$1';
$route['champions/(:any)/urf'] = 'Home/urf/$1';
$route['champions/(:any)/arena'] = 'Home/arena/$1';
$route['404_override'] = 'errors/page_missing';

$route['admin'] = 'Admin/admin';
$route['admin/logout'] = 'Admin/logout';
$route['admin/login'] = 'Admin/view_login';
$route['admin/user'] = 'User/index';
$route['admin/login_admin'] = 'Admin/login_admin';

$route['admin/add_blog'] = 'Admin/view_add_blog';
$route['admin/add_page'] = 'Admin/add_page';
$route['admin/ajax_add_blog'] = 'Admin/ajax_add_blog';
$route['admin/list_blog'] = 'Admin/list_blog';
$route['admin/list_blog/(:num)'] = 'Admin/list_blog';
$route['admin/add_chuyenmuc'] = 'Admin/view_add_chuyenmuc';
$route['admin/ajax_add_chuyenmuc'] = 'Admin/ajax_add_chuyenmuc';
$route['admin/list_chuyenmuc'] = 'Admin/list_chuyenmuc';
$route['admin/list_chuyenmuc/(:num)'] = 'Admin/list_chuyenmuc';
$route['admin/list_page'] = 'Admin/list_page';
$route['admin/list_url'] = 'Admin/list_url';
$route['admin/add_url'] = 'Admin/add_url';
$route['admin/ajax_url'] = 'Admin/ajax_url';
$route['admin/info'] = 'Admin/info';
$route['admin/ajax_author'] = 'Admin/ajax_author';
$route['admin/list_author'] = 'Admin/list_author';
$route['admin/pre_blog'] = 'Admin/pre_blog';
$route['admin/author/edit'] = 'Admin/authorEdit';

$route['admin/page_meta/form'] = 'PageMeta/form';
$route['admin/page_meta/form/(:any)'] = 'PageMeta/form/$1';
$route['admin/page_meta/save'] = 'PageMeta/save';
$route['admin/page_meta'] = 'PageMeta/index';


$route['api/export-db'] = 'Database/exportDB';

$route['crawler'] = 'crawler/index';
$route['crawler/crawl_from_file'] = 'crawler/crawl_from_file';
$route['crawler/crawl_from_url'] = 'crawler/crawl_from_url';

$route['api/summoners/search'] = 'ApiCall/summoners';

$route['api/list-rank-team-lol'] = 'ApiCall/getListRankTeamLOL';
$route['api/team/detail'] = 'ApiCall/getDetailTeam';
$route['api/team/detail-v2'] = 'ApiCall/getDetailTeamV2';
$route['api/team/achievement'] = 'ApiCall/getAchievement';
$route['api/team/top-detail'] = 'ApiCall/topDetail';

$route['profile/(:any)/(:any)/(:any)'] = 'User/profile/$1/$2/$3';
$route['api-call'] = 'ApiCall/get';
$route['api/champoin'] = 'ApiCall/getChampoin';
$route['api/search-name'] = 'ApiCall/searchName';
$route['get-image'] = 'ApiCall/getImage';
$route['api/get-version'] = 'ApiCall/getVersion';
$route['api/get-detail'] = 'ApiCall/getDetail';
$route['api/get-rank-user'] = 'ApiCall/getRankUser';
$route['api/get-matches'] = 'ApiCall/getMatches';
$route['api/get-matches-v2'] = 'ApiCall/getMatchesV2';
$route['api/get-info'] = 'ApiCall/getInfo';
$route['api/upload-image'] = 'Image/uploadImage';
$route['api/get-item'] = 'ApiCall/getItems';
$route['api/get-rune'] = 'ApiCall/getRune';
$route['api/get-summoner'] = 'ApiCall/getSummoner';
$route['api/get-detail-matches'] = 'ApiCall/getDetailMathches';
$route['api/update-team-detail'] = 'ApiCall/updateDataTeam';
$route['api/get-data-history'] = 'ApiCall/genDataHistory';


$route['rune_parser/parse_file'] = 'RuneParser/parse_file';

$route['author/(:any)'] = 'Home/author/$1';
// $route['team-color/(:any)'] = 'Person/teamColor/$1';
$route['author/(:any)'] = 'Home/author/$1';
// $route['(:any).html'] = 'Country/detail/$1';
$route['(:any)'] = 'Home/detail/$1';

$route['(:any)/(:any)/(:any)/(:any)'] = 'Image/profileIcons/$1/$2/$3/$4';

$route['(:any)/(:any)'] = 'Errors/page_missing';



