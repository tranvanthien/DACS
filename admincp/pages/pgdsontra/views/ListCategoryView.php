<?php

/**
 * @author 
 * @copyright 2011
 */

class ListCategoryView extends View
{
	public function ListCategoryView()
	{
		
	}
	
	public function run()
	{
		$list = $this->_data['list'];
		
		if($list != null)
		{
			foreach($list as $key => $item)
			{
				$parentCates = $item->ParentCategory;
				
                if(is_array($parentCates))
                {
				    $parentCates = array_reverse($parentCates);
				
				    $parentArr = array();
                    
				    foreach($parentCates as $cate)
					   $parentArr[] = '<a href="'.ADMINCP_URL.'/danh-muc/'.$cate->CategoryID.'/">'.$cate->Name.'</a>';
					 
				    $list[$key]->ParentCategory = join(' &rsaquo; ', $parentArr);
                }
                else
                {
                    $list[$key]->ParentCategory = '';
                }
				
				if($item->Featured == '1')
				{
					$list[$key]->HotCategory = 'Có';
				}
				else
				{
					$list[$key]->HotCategory = 'Không';
				}
				 
			}
			
			$this->assignData('list', $list);
		}

	}
}

?>