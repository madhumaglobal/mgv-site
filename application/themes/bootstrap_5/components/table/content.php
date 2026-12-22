<?php
if (!empty($content_component_setup['MAIN_TABLE']->component_setup_value)) 
{
	$table_code = json_decode($content_component_setup['MAIN_TABLE']->component_setup_value,true);

	echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
	echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
	echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
	echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );

	if (!empty($table_code['table_data'])) 
	{
		$table_data = json_decode($table_code['table_data'],true);
		if (!empty($table_data)) 
		{
			?>
			<table class="table <?= (!empty($table_code['table_class']) ? $table_code['table_class'] : '' ); ?>">   
			<?php
				$row = 1;
				foreach ($table_data as $key => $table_row) 
				{
					echo '<tr>';

					foreach ($table_row as $col_id => $table_col) 
					{
						if ($row == 1) 
						{
							echo '<th>'.$table_col.'</th>';
						}
						else
						{
							echo '<td>'.$table_col.'</td>';
						}
						
					}

					echo '</tr>';

					$row++;
				}
			?>
			</table>
			<?php
		}

	}

	echo (!empty($content_component->col_class) ? '</div>' : '' );
	echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' );
	echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
	echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
}
?>
