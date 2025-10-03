<?php
defined('APPPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

	/**
	 * Main controller _condtructor
	 */
	public function __construct() { 
        parent::__construct();
        //load admin model
        $this->load->model('admin/common_model', 'common');
    }

    /**
     * Owners list data
     */
    public function owners_listing_page() {
        // Listing Countires list
        $data = array();
        $data['breadcrumb'] = array('Home' => base_url('admin/home'), 'Owners' => '');
        $data['page_heading'] = 'Field Owners';
        $data['page_desc'] = 'All owners list, You can approve or block them.';
        // Getting countries
        $data['owners'] = $this->common->custom_results("SELECT id,name,email,phone,company,photo_name,approval,added_date,code_status,status FROM oleh_users WHERE user_role = 'field_owner'");
        $this->load->view('admin/owners_page', $data);
    }

    /**
     * Deleting Country
     */
    public function deleting_specfic_record() {
        $response = array();
        if($this->input->post('type') == "delete") {
            $id = $this->input->post('id');
            $table = $this->input->post('table_name');
            if(!empty($id)) {
                $result = $this->common->delete_specific_record($table, 'id', $id);
                if($result == 'success') {
                    $response['response'] = 'success';
                } else {
                    $response['response'] = 'error';
                }
            } else {
                $response['response'] = 'empty';
            }
        }
        echo json_encode($response);
    }

    /**
     * Country Status Change
     */
    public function change_status_specific_record() {
        $response = $update_data = array();
        if($this->input->post('type') == "status") {
            $id = $this->input->post('id');
            $table = $this->input->post('table_name');
            $status = $this->input->post('status');
            $status = ($status == '1') ? '0' : '1';
            $update_data['status'] = $status;
            $updated = $this->common->updating_record($table, $update_data, $id);
            if($updated == 'success') {
                $response['response'] = 'success';
            } else {
                $response['response'] = 'error';
            }
        }
        echo json_encode($response);
    }

    /**
     * Country Status Change
     */
    public function approve_specific_user() {
        $response = $update_data = array();
        if($this->input->post('type') == "approve") {
            $id = $this->input->post('id');
            $table = $this->input->post('table_name');
            $approve = $this->input->post('approve');
            $approve = ($approve == '1') ? '0' : '1';
            $update_data['approval'] = $approve;
            $updated = $this->common->updating_record($table, $update_data, $id);
            if($updated == 'success') {
                $response['response'] = 'success';
            } else {
                $response['response'] = 'error';
            }
        }
        echo json_encode($response);
    }

    /**
     * Owners list data
     */
    public function players_listing_page() {
        // Listing Countires list
        $data = array();
        $data['breadcrumb'] = array('Home' => base_url('admin/home'), 'Players List' => '');
        $data['page_heading'] = 'Players List';
        $data['page_desc'] = 'All players list, You can approve, block and manage them.';
        // Getting countries
        $players_sql = $this->common->custom_results("SELECT id,name,email,phone,date_of_birth,nationality,city,country,code_status,photo_name,approval,added_date,status FROM oleh_users WHERE user_role = 'player' ORDER BY id DESC");
        $players_data = array();
        if($players_sql != false) {
            foreach ($players_sql as $player) {
                $location_data = $this->common->custom_results("SELECT CT.name as city_name, CN.name as country_name FROM cities CT, countries CN WHERE CT.country_id = CN.id AND CT.id = '" . $player['city'] . "' AND CN.id = '" . $player['country'] . "' LIMIT 1");
                $players_data[] = array(
                    'id'    => $player['id'],
                    'name'  => $player['name'],
                    'email' => $player['email'],
                    'phone' => $player['phone'],
                    'code_status' => $player['code_status'],
                    'dob'   => ($player['date_of_birth'] == '' || $player['date_of_birth'] == null) ? '' : $player['date_of_birth'],
                    'nationality' => ($player['nationality'] == '' || $player['nationality'] == null) ? '' : $player['nationality'],
                    'city'  => $location_data[0]['city_name'],
                    'country'   => $location_data[0]['country_name'],
                    'photo' => ($player['photo_name'] == '' || $player['photo_name'] == null) ? base_url('uploads/player_icon.png') : base_url('uploads/users/' . $player['photo_name']),
                    'approval'  => ($player['approval'] == '' || $player['approval'] == null) ? '' : $player['approval'],
                    'added'  => date('F j, Y, g:i A', strtotime($player['added_date'])),
                    'status' => $player['status'],
                );
            }
        }
        $data['players'] = $players_data;
        $this->load->view('admin/players_page', $data);
    }
    
    /**
     * Country Status Change
     */
    public function delete_owner_with_all_data() {
        $response = $update_data = array();
        if($this->input->post('type') == "delete") {
            $user_id = $this->input->post('id');
            
            if(!empty($user_id)) {
            
                //Delete record from users table
                $this->common->delete_record('oleh_users', $user_id);
                
                //Delete record from clubs table
                $clubs_data = $this->common->custom_results("SELECT id FROM clubs WHERE user_id = '". $user_id ."'");
                if($clubs_data != false) {
                    foreach($clubs_data as $club) {
                        //Delete Facilities
                        $this->common->delete_record('club_facilities', $club['id']);
                        
                        //Delete Timings
                        $this->common->delete_record('club_timings', $club['id']);
                        
                        //Delete Reviews
                        $this->common->delete_record('club_reviews', $club['id']);
                        
                        //Delete Reviews
                        $this->common->delete_record('featured_clubs', $club['id']);
                        
                        //Delete Fields data
                        $fields_data = $this->common->custom_results("SELECT id FROM fields WHERE club_id = '". $club['id'] ."' AND user_id = '". $user_id ."'");
                        if($fields_data != false) {
                            foreach($fields_data as $field) {
                                $where = array('club_id' => $club['id'], 'field_id' => $field['id']);
                                
                                //Delete Field users blocked
                                $this->common->delete_record('field_blocked_users', '', $where);
                                
                                //Delete Field images
                                $where = array('field_id' => $field['id']);
                                $this->common->delete_record('field_images', '', $where);
                                
                                //Delete Field Offers
                                $this->common->delete_record('field_offers', '', $where);
                                
                                //Delete Field Prices
                                $this->common->delete_record('field_prices', '', $where);
                                
                            }
                            //Deleting Fields
                            $where = array('club_id' => $club['id'], 'user_id' => $user_id);
                            $this->common->delete_record('fields', '', $where);
                        }
                        
                        //Delete Booking Data
                        $booking_data = $this->common->custom_results("SELECT id FROM field_booking WHERE club_id = '". $club['id'] ."'");
                        if($booking_data != false) {
                            foreach($booking_data as $booking) {
                                $where = array('booking_id' => $booking['id']);
                                //Delete booking facilities
                                $this->common->delete_record('booking_facilities', '', $where);
                                
                                //Delete booking attends
                                $this->common->delete_record('bookings_attend', '', $where);
                                
                                //Delete booking notification
                                $this->common->delete_record('booking_notify', '', $where);
                                
                                //Delete Notification
                                $this->common->delete_record('notifications', '', $where);
                            }
                            //Deleting Bookings
                            $where = array('club_id' => $club['id']);
                            $this->common->delete_record('field_booking', '', $where);
                        }
                    }
                    //Deleting clubs
                    $where = array('user_id' => $user_id);
                    $this->common->delete_record('clubs', '', $where);
                }
                
                if($updated == 'success') {
                    $response['response'] = 'success';
                } else {
                    $response['response'] = 'error';
                }
            
            } else {
                $response['response'] = 'error';
            }
        }
        echo json_encode($response);
    }

}
