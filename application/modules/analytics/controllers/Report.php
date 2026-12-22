<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Report extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->database();
        $this->load->model('analytics/report_model');
    }

    /*
    * Code By Madhuma Corporation Limited
    * www.madhuma.com, 
    * Programmer : Pawan Patidar
    * Code Start
    */



    public function index($m_subdomain)
    {
        $data['page_title'] = lang('app_super_users_add_new');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['active_theme'] = $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['module_list'] = $this->report_model->getModuleList();
        if (!empty($_GET['module']) && !empty($_GET['graph_type']) && !empty($_GET['time_frame'])) 
        {
          
            $data['find_module'] = $module = $_GET['module'];
            $data['find_report_type'] = $report_type = $_GET['report_type'];
            $data['find_graph_type'] = $graph_type = $_GET['graph_type'];
            $data['find_time_frame'] = $time_frame = $_GET['time_frame'];
            $data['find_report_all_data'] = $_GET;
            $data['module_reports'] = $this->module_reports($m_subdomain,$_GET);       
        }

        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/analytics/report_view', $data);

    }

    function module_reports($m_subdomain,$report_find=array()) 
    {
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
      
        if (($report_find['time_frame'] == 'HOURLY') && !empty($report_find['date'])) 
        {

            
            $report_type = $report_find['report_type'];
        
            for ($hours = 0; $hours <= 23; $hours++) :
                $hours = sprintf("%02d", $hours);
                $from_date = $report_find['date'].' '.$hours.':00:00';

                $to_date = $report_find['date'].' '.sprintf("%02d",($hours + 1 )).':00:00';


                $this->db->select('count(site_users.id) as total_user');
                $this->db->join('site_users', 'site_users.user_id = users.id','left');
                if (!empty($report_type) && ($report_type != 'ALL')) 
                {
                    $this->db->where('site_users.user_type',$report_type);
                }
                $this->db->where('users.created_at >=', $from_date);
                $this->db->where('users.created_at <=', $to_date);
                $report_graph_all_data  = $this->db->get('users')->row();


        
                if (!empty($report_graph_all_data)) 
                {            
                    $report_graph_data[0][$hours.'-'.sprintf("%02d",($hours + 1))] =  $report_graph_all_data->total_user;
                }
                else
                {
                    $report_graph_data[0][$hours.'-'. sprintf("%02d",($hours + 1))] = 0 ;
                }


            endfor;

            $this->db->select('users.*,site_users.user_type');
            $this->db->join('site_users', 'site_users.user_id = users.id','left');
            if (!empty($report_type) && ($report_type != 'ALL')) 
            {
            $this->db->where('site_users.user_type',$report_type);
            }
            $this->db->where('DATE(users.created_at)', $report_find['date']);
            $report_table_data  = $this->db->get('users')->result(); 
          
         
        }
        else if(($report_find['time_frame'] == 'MONTHLY'))
        {
            $year = $report_find['year'];
            $report_type = $report_find['report_type'];
            if (!empty($report_type) && ($report_type != 'ALL')) 
            {
                $report_graph_data = $this->report_model->custom_query("SELECT SUM(IF(month = '1', total, 0)) AS 'Jan', SUM(IF(month = '2', total, 0)) AS 'Feb', SUM(IF(month = '3', total, 0)) AS 'Mar', SUM(IF(month = '4', total, 0)) AS 'Apr', SUM(IF(month = '5', total, 0)) AS 'May', SUM(IF(month = '6', total, 0)) AS 'Jun', SUM(IF(month = '7', total, 0)) AS 'Jul', SUM(IF(month = '8', total, 0)) AS 'Aug', SUM(IF(month = '9', total, 0)) AS 'Sep', SUM(IF(month = '10', total, 0)) AS 'Oct', SUM(IF(month = '11', total, 0)) AS 'Nov', SUM(IF(month = '12', total, 0)) AS 'Dec' FROM ( SELECT month(created_at) AS month , count(created_at) as total FROM `site_users` LEFT JOIN `users` on site_users.user_id=users.id  WHERE year(`created_at`) = '$year' AND `user_type` ='$report_type' GROUP BY month(created_at)) as e");
            }
            else
            {
                $report_graph_data = $this->report_model->custom_query("SELECT SUM(IF(month = '1', total, 0)) AS 'Jan', SUM(IF(month = '2', total, 0)) AS 'Feb', SUM(IF(month = '3', total, 0)) AS 'Mar', SUM(IF(month = '4', total, 0)) AS 'Apr', SUM(IF(month = '5', total, 0)) AS 'May', SUM(IF(month = '6', total, 0)) AS 'Jun', SUM(IF(month = '7', total, 0)) AS 'Jul', SUM(IF(month = '8', total, 0)) AS 'Aug', SUM(IF(month = '9', total, 0)) AS 'Sep', SUM(IF(month = '10', total, 0)) AS 'Oct', SUM(IF(month = '11', total, 0)) AS 'Nov', SUM(IF(month = '12', total, 0)) AS 'Dec' FROM ( SELECT month(created_at) AS month , count(created_at) as total FROM `site_users` LEFT JOIN `users` on site_users.user_id=users.id  WHERE year(`created_at`) = '$year' GROUP BY month(created_at)) as e");   
            }
            $this->db->select('users.*,site_users.user_type');
            $this->db->join('site_users', 'site_users.user_id = users.id','left');
            if (!empty($report_type) && ($report_type != 'ALL')) 
            {
            $this->db->where('site_users.user_type',$report_type);
            }
            $this->db->where('year(users.created_at)', $year);
            $report_table_data  = $this->db->get('users')->result(); 
           
        } 
        else if(($report_find['time_frame'] == 'YEARLY'))
        {
            $report_type = $report_find['report_type'];
            $from_year = $report_find['from_year'];
            $to_year = $report_find['to_year'];

            $this->db->select('users.*,site_users.user_type');
            $this->db->join('site_users', 'site_users.user_id = users.id','left');
            if (!empty($report_type) && ($report_type != 'ALL')) 
            {
            $this->db->where('site_users.user_type',$report_type);
            }
            $this->db->where('year(users.created_at) >=', $from_year);
            $this->db->where('year(users.created_at) <=', $to_year);
            $report_table_data  = $this->db->get('users')->result();

            $this->db->select('year(created_at) as year, count(site_users.id) as total_user');
            $this->db->join('site_users', 'site_users.user_id = users.id','left');
            if (!empty($report_type) && ($report_type != 'ALL')) 
            {
            $this->db->where('site_users.user_type',$report_type);
            }
            $this->db->where('year(users.created_at) >=', $from_year);
            $this->db->where('year(users.created_at) <=', $to_year);
            $this->db->group_by('year(created_at)');
            $report_graph_all_data  = $this->db->get('users')->result();
           
           $report_graph_data[0]= array();
            if (!empty($report_graph_all_data)) 
            {
                foreach ($report_graph_all_data as $report_graph_single_data) 
                {
                    $report_graph_data[0][$report_graph_single_data->year] =  $report_graph_single_data->total_user;
                }
            }

        }
        else if(($report_find['time_frame'] == 'WEEKLY'))
        {
            $year = $report_find['year'];
            $report_type = $report_find['report_type'];
            if (!empty($report_type) && ($report_type != 'ALL')) 
            {
                $report_graph_data = $this->report_model->custom_query("SELECT SUM(IF(week = '1', total, 0)) AS '1-week', SUM(IF(week = '2', total, 0)) AS '2-week', SUM(IF(week = '3', total, 0)) AS '3-week', SUM(IF(week = '4', total, 0)) AS '4-week', SUM(IF(week = '5', total, 0)) AS '5-week', SUM(IF(week = '6', total, 0)) AS '6-week', SUM(IF(week = '7', total, 0)) AS '7-week', SUM(IF(week = '8', total, 0)) AS '8-week', SUM(IF(week = '9', total, 0)) AS '9-week', SUM(IF(week = '10', total, 0)) AS '10-week', SUM(IF(week = '11', total, 0)) AS '11-week', SUM(IF(week = '12', total, 0)) AS '12-week', SUM(IF(week = '13', total, 0)) AS '13-week', SUM(IF(week = '14', total, 0)) AS '14-week', SUM(IF(week = '15', total, 0)) AS '15-week', SUM(IF(week = '16', total, 0)) AS '16-week', SUM(IF(week = '17', total, 0)) AS '17-week', SUM(IF(week = '18', total, 0)) AS '18-week', SUM(IF(week = '19', total, 0)) AS '19-week', SUM(IF(week = '20', total, 0)) AS '20-week', SUM(IF(week = '21', total, 0)) AS '21-week', SUM(IF(week = '22', total, 0)) AS '22-week', SUM(IF(week = '23', total, 0)) AS '23-week', SUM(IF(week = '24', total, 0)) AS '24-week', SUM(IF(week = '25', total, 0)) AS '25-week', SUM(IF(week = '26', total, 0)) AS '26-week', SUM(IF(week = '27', total, 0)) AS '27-week', SUM(IF(week = '28', total, 0)) AS '28-week', SUM(IF(week = '29', total, 0)) AS '29-week', SUM(IF(week = '30', total, 0)) AS '30-week', SUM(IF(week = '31', total, 0)) AS '31-week', SUM(IF(week = '32', total, 0)) AS '32-week', SUM(IF(week = '33', total, 0)) AS '33-week', SUM(IF(week = '34', total, 0)) AS '34-week', SUM(IF(week = '35', total, 0)) AS '35-week', SUM(IF(week = '36', total, 0)) AS '36-week', SUM(IF(week = '37', total, 0)) AS '37-week', SUM(IF(week = '38', total, 0)) AS '38-week', SUM(IF(week = '39', total, 0)) AS '39-week', SUM(IF(week = '40', total, 0)) AS '40-week', SUM(IF(week = '41', total, 0)) AS '41-week', SUM(IF(week = '42', total, 0)) AS '42-week', SUM(IF(week = '43', total, 0)) AS '43-week', SUM(IF(week = '44', total, 0)) AS '44-week', SUM(IF(week = '45', total, 0)) AS '45-week', SUM(IF(week = '46', total, 0)) AS '46-week', SUM(IF(week = '47', total, 0)) AS '47-week', SUM(IF(week = '48', total, 0)) AS '48-week', SUM(IF(week = '49', total, 0)) AS '49-week', SUM(IF(week = '50', total, 0)) AS '50-week', SUM(IF(week = '51', total, 0)) AS '51-week', SUM(IF(week = '52', total, 0)) AS '52-week' FROM ( SELECT DATE_FORMAT(created_at,'%V') AS week , count(created_at) as total FROM `site_users` LEFT JOIN `users` on site_users.user_id=users.id  WHERE year(`created_at`) = '$year' AND `user_type` ='$report_type' GROUP BY DATE_FORMAT(created_at,'%V')) as e");
            }
            else
            {
                $report_graph_data = $this->report_model->custom_query("SELECT SUM(IF(week = '1', total, 0)) AS '1-week', SUM(IF(week = '2', total, 0)) AS '2-week', SUM(IF(week = '3', total, 0)) AS '3-week', SUM(IF(week = '4', total, 0)) AS '4-week', SUM(IF(week = '5', total, 0)) AS '5-week', SUM(IF(week = '6', total, 0)) AS '6-week', SUM(IF(week = '7', total, 0)) AS '7-week', SUM(IF(week = '8', total, 0)) AS '8-week', SUM(IF(week = '9', total, 0)) AS '9-week', SUM(IF(week = '10', total, 0)) AS '10-week', SUM(IF(week = '11', total, 0)) AS '11-week', SUM(IF(week = '12', total, 0)) AS '12-week', SUM(IF(week = '13', total, 0)) AS '13-week', SUM(IF(week = '14', total, 0)) AS '14-week', SUM(IF(week = '15', total, 0)) AS '15-week', SUM(IF(week = '16', total, 0)) AS '16-week', SUM(IF(week = '17', total, 0)) AS '17-week', SUM(IF(week = '18', total, 0)) AS '18-week', SUM(IF(week = '19', total, 0)) AS '19-week', SUM(IF(week = '20', total, 0)) AS '20-week', SUM(IF(week = '21', total, 0)) AS '21-week', SUM(IF(week = '22', total, 0)) AS '22-week', SUM(IF(week = '23', total, 0)) AS '23-week', SUM(IF(week = '24', total, 0)) AS '24-week', SUM(IF(week = '25', total, 0)) AS '25-week', SUM(IF(week = '26', total, 0)) AS '26-week', SUM(IF(week = '27', total, 0)) AS '27-week', SUM(IF(week = '28', total, 0)) AS '28-week', SUM(IF(week = '29', total, 0)) AS '29-week', SUM(IF(week = '30', total, 0)) AS '30-week', SUM(IF(week = '31', total, 0)) AS '31-week', SUM(IF(week = '32', total, 0)) AS '32-week', SUM(IF(week = '33', total, 0)) AS '33-week', SUM(IF(week = '34', total, 0)) AS '34-week', SUM(IF(week = '35', total, 0)) AS '35-week', SUM(IF(week = '36', total, 0)) AS '36-week', SUM(IF(week = '37', total, 0)) AS '37-week', SUM(IF(week = '38', total, 0)) AS '38-week', SUM(IF(week = '39', total, 0)) AS '39-week', SUM(IF(week = '40', total, 0)) AS '40-week', SUM(IF(week = '41', total, 0)) AS '41-week', SUM(IF(week = '42', total, 0)) AS '42-week', SUM(IF(week = '43', total, 0)) AS '43-week', SUM(IF(week = '44', total, 0)) AS '44-week', SUM(IF(week = '45', total, 0)) AS '45-week', SUM(IF(week = '46', total, 0)) AS '46-week', SUM(IF(week = '47', total, 0)) AS '47-week', SUM(IF(week = '48', total, 0)) AS '48-week', SUM(IF(week = '49', total, 0)) AS '49-week', SUM(IF(week = '50', total, 0)) AS '50-week', SUM(IF(week = '51', total, 0)) AS '51-week', SUM(IF(week = '52', total, 0)) AS '52-week' FROM ( SELECT DATE_FORMAT(created_at,'%V') AS week , count(created_at) as total FROM `site_users` LEFT JOIN `users` on site_users.user_id=users.id  WHERE year(`created_at`) = '$year' GROUP BY DATE_FORMAT(created_at,'%V')) as e");
            }
            $this->db->select('users.*,site_users.user_type');
            $this->db->join('site_users', 'site_users.user_id = users.id','left');
            if (!empty($report_type) && ($report_type != 'ALL')) 
            {
            $this->db->where('site_users.user_type',$report_type);
            }
            $this->db->where('year(users.created_at)', $year);
            $report_table_data  = $this->db->get('users')->result();

        }
        else if(($report_find['time_frame'] == 'DAILY'))
        {

            $report_graph_data[0]= array();
            if (!empty($report_find['month']) && !empty($report_find['year'])) 
            {
    
                $total_month_days = cal_days_in_month(CAL_GREGORIAN,$report_find['month'],$report_find['year']);
                $year = $report_find['year'];
                $report_type = $report_find['report_type'];
                $month = $report_find['month'];
               

                for ($days = 1; $days <= $total_month_days; $days++) :
                    $date = $report_find['year'].'-'.$report_find['month'].'-'.$days;

                    $this->db->select('count(site_users.id) as total_user');
                    $this->db->join('site_users', 'site_users.user_id = users.id','left');
                    if (!empty($report_type) && ($report_type != 'ALL')) 
                    {
                    $this->db->where('site_users.user_type',$report_type);
                    }
                    $this->db->where('DATE(users.created_at)', $date);
                    $this->db->group_by('DATE(created_at)');
                    $report_graph_all_data  = $this->db->get('users')->row();

                    if (!empty($report_graph_all_data)) 
                    {            
                        $report_graph_data[0][$date] =  $report_graph_all_data->total_user;
                    }
                    else
                    {
                        $report_graph_data[0][$date] = 0 ;
                    }
                endfor;




                $this->db->select('users.*,site_users.user_type');
                $this->db->join('site_users', 'site_users.user_id = users.id','left');
                if (!empty($report_type) && ($report_type != 'ALL')) 
                {
                $this->db->where('site_users.user_type',$report_type);
                }
                $this->db->where('year(users.created_at)', $report_find['year']);
                $this->db->where('month(users.created_at)', $report_find['month']);
                $report_table_data  = $this->db->get('users')->result(); 
             

            }
            
        }
  
        $data['report_type'] = strtolower($report_find['report_type']);
       
        $data['report_graph_data'] = $report_graph_data;
        $data['report_table_data'] = $report_table_data;
        
        return $data;
    }


/* Code End */
}
