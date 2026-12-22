<?php

if (!defined('BASEPATH'))

exit('No direct script access allowed');

class Currency_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    /**
     * This function get currency single record.
     *
     * @param integer $id   id contain id of currency which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of single currency
    */

    function GetGlobalCurrency($currency_code)
    {   
        return $this->db->get_where('site_currency',array('currency_code'=>$currency_code))->row();  
    }


    /**
     * This function add currency record.
     *
     * @param array   $data  data contain all the data which will be added to record.
     * 
     * @author Pawan Patidar
     * @return id of added currency
    */

    /**
     * This function get currency record.
     *
     * @param integer $site_id    site_id contain site_id of currency which will be get.
     * 
     * @author Pawan Patidar
     * @return data of currency record
    */
    
    function CurrencyList($site_id)
    {   
        return $this->db->order_by('currency_name', 'asc')->get_where('site_currency',array('site_id' => $site_id));  
    }

    function EnsureSiteCurrencies($site_id)
    {
        $existing = $this->db->where('site_id', $site_id)->count_all_results('site_currency');
        if ($existing > 0) {
            return;
        }

        $defaults = array(
            array('INR', 'Indian Rupee', '₹'),
            array('USD', 'US Dollar', '$'),
            array('EUR', 'Euro', '€'),
            array('GBP', 'British Pound', '£'),
            array('AUD', 'Australian Dollar', 'A$'),
            array('CAD', 'Canadian Dollar', 'C$'),
            array('AED', 'UAE Dirham', 'د.إ'),
            array('SGD', 'Singapore Dollar', 'S$'),
            array('JPY', 'Japanese Yen', '¥'),
        );

        foreach ($defaults as $currency) {
            $this->db->insert('site_currency', array(
                'site_id' => $site_id,
                'currency_code' => $currency[0],
                'currency_name' => $currency[1],
                'currency_symbol' => $currency[2],
                'conversion_rate' => '1',
            ));
        }
    }


}
