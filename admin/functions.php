<?php
// $tname and $fname are fixed names from the code; only $value comes from the user.
function del($tname,$fname,$value)
{
	db_query("delete from $tname where $fname = ?", array((int) $value));
}
