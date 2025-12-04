<?php

class CounterView extends View
{
	public function CounterView()
	{
		
	}
	
	public function run()
	{
		$view = $this->_data['view'];
	
		
		$viewArr = array();
		
		while(intval($view) > 0)
		{
			
			$viewArr[] = $view % 10;
			
			$view /= 10;
		
		}
		
		$this->assignData('viewArr', $viewArr);
	}
}

?>