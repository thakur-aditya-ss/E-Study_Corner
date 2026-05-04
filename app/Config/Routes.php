<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('General');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
//$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'General::index');
$routes->get('vision', 'General::vision');
$routes->get('benefits', 'General::benefits');
$routes->get('newstudent', 'General::newstudent');
$routes->get('contact', 'General::contact');
$routes->get('developer', 'General::developer');
$routes->get('login', 'General::login');
$routes->post('saveragistration', 'General::saveragistration');
$routes->post('saveenquiry', 'General::saveenquiry');
$routes->post('processlogin', 'General::processlogin');
$routes->get('student/dashboard', 'Student::dashboard');
$routes->get('student/feedback', 'Student::feedback');
$routes->get('student/myprofile', 'Student::myprofile');
$routes->get('student/changepass', 'Student::changepass');
$routes->get('student/logout', 'Student::logout');


$routes->get('student/upload', 'Student::upload');
$routes->get('student/download', 'Student::download');
$routes->get('student/discussion', 'Student::discussion');
$routes->get('student/study', 'Student::study');
$routes->post('student/savefeedback', 'Student::savefeedback');
$routes->post('student/saveupload', 'Student::saveupload');
$routes->post('student/UpdatePass', 'Student::UpdatePass');
$routes->post('student/saveprofile', 'Student::saveprofile');
$routes->get('admin/dashboard', 'admin::dashboard');
$routes->get('admin/download', 'admin::download');
$routes->get('admin/studymaterial', 'admin::studymaterial');
$routes->post('admin/savestudymaterial', 'admin::savestudymaterial');
$routes->get('admin/viewquery','admin::viewquery');
$routes->get('admin/viewstudents', 'admin::viewstudents');
$routes->get('admin/viewfeedbacks', 'admin::viewfeedbacks');
$routes->get('admin/events', 'admin::events');
$routes->post('admin/saveevents', 'admin::saveevents');
$routes->get('admin/viewenquiry', 'admin::viewenquiry');
$routes->get('admin/sendsms', 'admin::sendsms');
$routes->get('admin/sendemail', 'admin::sendemail');
$routes->post('admin/sendnow', 'admin::sendnow');
$routes->get('admin/assignment', 'admin::assignment');
$routes->get('student/downmaterial', 'student::downmaterial');
$routes->get('student/downadmintask', 'student::downadmintask');
$routes->get('admin/changepass', 'admin::changepass');
$routes->post('admin/savechangepass', 'admin::savechangepass');
$routes->get('admin/logout', 'admin::logout');
$routes->get('admin/uploadassignment', 'admin::uploadassignment');
$routes->post('admin/saveadminupload', 'admin::saveadminupload');
$routes->post('admin/savenotification', 'admin::savenotification');
$routes->post('verifyemail', 'General::verifyemail');
$routes->post('verifyotp', 'General::verifyotp');
$routes->post('newpass', 'General::newpass');
$routes->post('admin/UpdateAdminPass','Admin::UpdateAdminPass');
$routes->get('login','admin::logout');
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
