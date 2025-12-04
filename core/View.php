<?php

class View
{
	private $_template = '';
	public $_data;
	private $_type;
	private $_name;
	
	
	public function View($type, $name)
	{
		$this->set($type, $name);
	}
    
    public function setAdminEditLink($url = '')
    {
        /*
        global $user;
        
        if($user->isLogined())
        {
            if($url != '')
            {
                $url = ADMINCP_URL.$url;
            }
            
            
            if($this->_data['editLink'] != null)
            {
                $url = ADMINCP_URL.$this->_data['editLink'];
            }
                
            $this->assignData('editBox', '<br /><div class="admin_edit_box"style="float:right;padding-left:10px;color:#017fff;">Chỉnh sửa : <a target="_blank" href="'.$url.'"title="Click vào đây để sửa nội dung trong Backend!"><img src="'.ADMINCP_URL.'/images/edit.png"></a></div><div style="clear:both;"></div><br />');
        }
        */
    }
	
	public function set($type, $name)
	{
		$this->_type = $type;
		$this->_name = $name;
	}
    
    public function setTemplateName($name)
    {
        $this->_name = $name;
    }
	
	public function assignData($name, $data)
	{
		$this->_data[$name] = $data;
	}
	
	public function setTemplate($template)
	{
		$this->_template = $template;
	}
	
	public function run()
	{
		
	}
	
	public function loadTemplate()
	{
		global $page;
		
		if($this->_data != null)
		{
			foreach($this->_data as $name => $data)
			{
				$$name = $data;
			}
		}
		
		if($this->_template == '')
		{
			$this->_template = $page->getTemplate();
		}
       
		
		$path = packageToPath($this->_template);
		
		$this->_name = strtolower($this->_name);
        
		$path = strtolower($path);
	
//		$path = TEMPLATE_PATH.DS.$path.DS.$this->_type.'s'.DS.$this->_name.'.php';
		$path = TEMPLATE_PATH.$path.DS.$this->_type.'s'.DS.$this->_name.'.php';

		
		if(file_exists($path))
		{
			include($path);
		}
		else
		{
            print_r($path);
			throw new ImportTemplateException("Could not load $this->_type template");
		}	
	}
}

?>