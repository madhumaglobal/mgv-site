<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class MgvCi3Result
{
	protected $rows = array();

	public function __construct($rows)
	{
		$this->rows = is_array($rows) ? $rows : array();
	}

	public function num_rows()
	{
		return count($this->rows);
	}

	public function result($type = 'object')
	{
		if ($type === 'array')
		{
			return $this->result_array();
		}
		$out = array();
		foreach ($this->rows as $row)
		{
			$out[] = (object) $row;
		}
		return $out;
	}

	public function result_array()
	{
		return $this->rows;
	}

	public function row($n = 0, $type = 'object')
	{
		if ( ! isset($this->rows[$n]))
		{
			return $type === 'array' ? NULL : NULL;
		}
		return $type === 'array' ? $this->rows[$n] : (object) $this->rows[$n];
	}

	public function row_array($n = 0)
	{
		return isset($this->rows[$n]) ? $this->rows[$n] : NULL;
	}

	public function first_row($type = 'object')
	{
		return $this->row(0, $type);
	}

	public function free_result()
	{
		$this->rows = array();
	}
}

class MgvCi3Database
{
	public $conn_id;
	protected $qb_select = array();
	protected $qb_from = array();
	protected $qb_join = array();
	protected $qb_where = array();
	protected $qb_like = array();
	protected $qb_group = array();
	protected $qb_order = array();
	protected $qb_limit = NULL;
	protected $qb_offset = NULL;
	protected $qb_group_stack = array();
	protected $last_query = '';

	public static function connect()
	{
		$db = array();
		$active_group = 'default';
		require APPPATH.'config/database.php';
		$cfg = $db[$active_group];
		$mysqli = @new mysqli(
			$cfg['hostname'] !== '' ? $cfg['hostname'] : 'localhost',
			$cfg['username'],
			$cfg['password'],
			$cfg['database'],
			! empty($cfg['port']) ? (int) $cfg['port'] : NULL
		);
		if ($mysqli->connect_errno)
		{
			show_error('Unable to connect to the database: '.$mysqli->connect_error);
		}
		$charset = ! empty($cfg['char_set']) ? $cfg['char_set'] : 'utf8';
		$mysqli->set_charset($charset);
		$instance = new self();
		$instance->conn_id = $mysqli;
		return $instance;
	}

	public function query($sql)
	{
		$this->last_query = $sql;
		try
		{
			$result = $this->conn_id->query($sql);
		}
		catch (\mysqli_sql_exception $e)
		{
			show_error('Database error: '.$e->getMessage().'<br>'.$sql);
		}
		if ($result === FALSE)
		{
			show_error('Database error: '.$this->conn_id->error.'<br>'.$sql);
		}
		if ($result === TRUE)
		{
			return TRUE;
		}
		$rows = array();
		while ($row = $result->fetch_assoc())
		{
			$rows[] = $row;
		}
		$result->free();
		return new MgvCi3Result($rows);
	}

	public function select($select = '*', $escape = NULL)
	{
		if (is_array($select))
		{
			$select = implode(', ', $select);
		}
		$this->qb_select[] = $this->_protect_select_list($select);
		return $this;
	}

	public function from($from)
	{
		$this->qb_from[] = $this->_protect_from($from);
		return $this;
	}

	public function join($table, $cond, $type = '')
	{
		$this->qb_join[] = strtoupper($type !== '' ? $type : 'INNER').' JOIN '.$this->_protect_from($table).' ON '.$cond;
		return $this;
	}

	public function where($key, $value = NULL, $escape = NULL)
	{
		return $this->_where($key, $value, 'AND ');
	}

	public function or_where($key, $value = NULL, $escape = NULL)
	{
		return $this->_where($key, $value, 'OR ');
	}

	public function where_in($key = NULL, $values = NULL)
	{
		return $this->_where_in($key, $values, FALSE, 'AND ');
	}

	public function where_not_in($key = NULL, $values = NULL)
	{
		return $this->_where_in($key, $values, TRUE, 'AND ');
	}

	public function like($field, $match = '', $side = 'both', $escape = NULL)
	{
		return $this->_like($field, $match, 'AND ', $side);
	}

	public function or_like($field, $match = '', $side = 'both', $escape = NULL)
	{
		return $this->_like($field, $match, 'OR ', $side);
	}

	public function group_start()
	{
		$this->qb_group_stack[] = count($this->qb_where);
		$this->qb_where[] = array('sql' => (count($this->qb_where) ? 'AND ' : '').'(', 'raw' => TRUE);
		return $this;
	}

	public function group_end()
	{
		$this->qb_where[] = array('sql' => ')', 'raw' => TRUE);
		array_pop($this->qb_group_stack);
		return $this;
	}

	public function group_by($by)
	{
		$this->qb_group[] = $by;
		return $this;
	}

	public function order_by($orderby, $direction = '', $escape = NULL)
	{
		$this->qb_order[] = trim($orderby.' '.$direction);
		return $this;
	}

	public function limit($value, $offset = 0)
	{
		if ($value)
		{
			$this->qb_limit = (int) $value;
		}
		if ($offset)
		{
			$this->qb_offset = (int) $offset;
		}
		return $this;
	}

	public function get($table = '', $limit = NULL, $offset = NULL)
	{
		if ($table !== '')
		{
			$this->from($table);
		}
		if ($limit !== NULL)
		{
			$this->limit($limit, $offset);
		}
		$sql = $this->_compile_select();
		$this->_reset_select();
		return $this->query($sql);
	}

	public function get_where($table = '', $where = NULL, $limit = NULL, $offset = NULL)
	{
		if ($where !== NULL)
		{
			$this->where($where);
		}
		return $this->get($table, $limit, $offset);
	}

	public function count_all_results($table = '', $reset = TRUE)
	{
		if ($table !== '')
		{
			$this->from($table);
		}
		$this->qb_select = array('COUNT(*) AS numrows');
		$sql = $this->_compile_select();
		if ($reset === TRUE)
		{
			$this->_reset_select();
		}
		$row = $this->query($sql)->row();
		return isset($row->numrows) ? (int) $row->numrows : 0;
	}

	public function count_all($table = '')
	{
		$sql = 'SELECT COUNT(*) AS numrows FROM '.$this->protect_identifiers($table);
		$row = $this->query($sql)->row();
		return isset($row->numrows) ? (int) $row->numrows : 0;
	}

	public function reset_query()
	{
		$this->_reset_select();
		return $this;
	}

	public function list_tables($constrain_by_prefix = FALSE)
	{
		$result = $this->query('SHOW TABLES');
		$tables = array();
		foreach ($result->result_array() as $row)
		{
			$tables[] = reset($row);
		}
		return $tables;
	}

	public function insert($table, $set = NULL)
	{
		if (is_array($set))
		{
			$fields = array();
			$values = array();
			foreach ($set as $key => $value)
			{
				$fields[] = $this->protect_identifiers($key);
				$values[] = $this->escape($value);
			}
			$sql = 'INSERT INTO '.$this->protect_identifiers($table).' ('.implode(', ', $fields).') VALUES ('.implode(', ', $values).')';
			return $this->query($sql);
		}
		return FALSE;
	}

	public function insert_batch($table, $set = NULL)
	{
		if ( ! is_array($set) OR empty($set))
		{
			return FALSE;
		}
		foreach ($set as $row)
		{
			$this->insert($table, $row);
		}
		return TRUE;
	}

	public function update($table, $set = NULL, $where = NULL)
	{
		if ($where !== NULL)
		{
			$this->where($where);
		}
		$values = array();
		foreach ((array) $set as $key => $value)
		{
			$values[] = $this->protect_identifiers($key).' = '.$this->escape($value);
		}
		$sql = 'UPDATE '.$this->protect_identifiers($table).' SET '.implode(', ', $values).$this->_compile_where();
		$this->_reset_select();
		return $this->query($sql);
	}

	public function delete($table, $where = '')
	{
		if ($where !== '')
		{
			$this->where($where);
		}
		$sql = 'DELETE FROM '.$this->protect_identifiers($table).$this->_compile_where();
		$this->_reset_select();
		return $this->query($sql);
	}

	public function insert_id()
	{
		return $this->conn_id->insert_id;
	}

	public function affected_rows()
	{
		return $this->conn_id->affected_rows;
	}

	public function last_query()
	{
		return $this->last_query;
	}

	public function table_exists($table)
	{
		$table = $this->conn_id->real_escape_string($table);
		$result = $this->query("SHOW TABLES LIKE '".$table."'");
		return $result->num_rows() > 0;
	}

	public function field_exists($field, $table)
	{
		$field = $this->conn_id->real_escape_string($field);
		$table = str_replace('`', '', $table);
		$result = $this->query('SHOW COLUMNS FROM `'.$table."` LIKE '".$field."'");
		return $result->num_rows() > 0;
	}

	public function escape($str)
	{
		if (is_array($str))
		{
			return array_map(array($this, 'escape'), $str);
		}
		if (is_null($str))
		{
			return 'NULL';
		}
		if (is_bool($str))
		{
			return $str ? '1' : '0';
		}
		if (is_int($str) OR is_float($str))
		{
			return $str;
		}
		return "'".$this->conn_id->real_escape_string((string) $str)."'";
	}

	public function escape_str($str)
	{
		return $this->conn_id->real_escape_string((string) $str);
	}

	protected function _protect_select_list($select)
	{
		$select = trim((string) $select);
		if ($select === '' OR $select === '*')
		{
			return '*';
		}
		$parts = array();
		$buffer = '';
		$depth = 0;
		$length = strlen($select);
		for ($i = 0; $i < $length; $i++)
		{
			$char = $select[$i];
			if ($char === '(')
			{
				$depth++;
			}
			elseif ($char === ')')
			{
				$depth--;
			}
			if ($char === ',' AND $depth === 0)
			{
				$parts[] = trim($buffer);
				$buffer = '';
				continue;
			}
			$buffer .= $char;
		}
		if (trim($buffer) !== '')
		{
			$parts[] = trim($buffer);
		}
		foreach ($parts as &$part)
		{
			if (preg_match('/^(.+?)\s+as\s+([a-zA-Z0-9_\-]+)$/i', $part, $match))
			{
				$part = $this->protect_identifiers(trim($match[1])).' AS '.$this->protect_identifiers($match[2]);
			}
			else
			{
				$part = $this->protect_identifiers($part);
			}
		}
		return implode(', ', $parts);
	}

	protected function _protect_from($from)
	{
		$from = trim((string) $from);
		if ($from === '' OR strpos($from, '(') !== FALSE OR strpos($from, ',') !== FALSE)
		{
			return $from;
		}
		if (preg_match('/^(.+?)\s+(?:as\s+)?([a-zA-Z0-9_]+)$/i', $from, $match) && strpos($from, ' ') !== FALSE)
		{
			return $this->protect_identifiers(trim($match[1])).' '.$match[2];
		}
		return $this->protect_identifiers($from);
	}

	public function protect_identifiers($item)
	{
		$item = trim((string) $item);
		if ($item === '*' OR strpos($item, '(') !== FALSE OR strpos($item, '`') !== FALSE OR strpos($item, ' ') !== FALSE)
		{
			return $item;
		}
		if (strpos($item, '.') !== FALSE)
		{
			$parts = explode('.', $item);
			foreach ($parts as &$part)
			{
				if ($part !== '*')
				{
					$part = '`'.str_replace('`', '', $part).'`';
				}
			}
			return implode('.', $parts);
		}
		return '`'.$item.'`';
	}

	protected function _clause_prefix($type)
	{
		if (empty($this->qb_where))
		{
			return '';
		}
		$last = rtrim($this->qb_where[count($this->qb_where) - 1]['sql']);
		if (substr($last, -1) === '(')
		{
			return '';
		}
		return $type;
	}

	protected function _where($key, $value = NULL, $type = 'AND ')
	{
		if (is_array($key))
		{
			foreach ($key as $k => $v)
			{
				$this->_where($k, $v, $type);
			}
			return $this;
		}
		$prefix = $this->_clause_prefix($type);
		$has_operator = (bool) preg_match('/\s|<|>|!|=|IS NULL|IS NOT NULL/i', (string) $key);
		if ( ! $has_operator)
		{
			$key = $this->protect_identifiers($key).' =';
		}
		else
		{
			$key = preg_replace_callback('/^([a-zA-Z0-9_\.]+)/', function ($m) {
				return $this->protect_identifiers($m[1]);
			}, $key);
		}
		if ($value === NULL)
		{
			if (preg_match('/(!=|<>)\s*$/', $key))
			{
				$key = preg_replace('/(!=|<>)\s*$/', '', $key);
				$this->qb_where[] = array('sql' => $prefix.$key.' IS NOT NULL', 'raw' => FALSE);
			}
			elseif ($has_operator)
			{
				$this->qb_where[] = array('sql' => $prefix.$key, 'raw' => FALSE);
			}
			else
			{
				$key = preg_replace('/=\s*$/', '', $key);
				$this->qb_where[] = array('sql' => $prefix.$key.' IS NULL', 'raw' => FALSE);
			}
			return $this;
		}
		$this->qb_where[] = array('sql' => $prefix.$key.' '.$this->escape($value), 'raw' => FALSE);
		return $this;
	}

	protected function _where_in($key, $values, $not, $type)
	{
		if ( ! is_array($values) OR empty($values))
		{
			$values = array(NULL);
		}
		$escaped = array();
		foreach ($values as $value)
		{
			$escaped[] = $this->escape($value);
		}
		$prefix = $this->_clause_prefix($type);
		$this->qb_where[] = array(
			'sql' => $prefix.$this->protect_identifiers($key).($not ? ' NOT IN (' : ' IN (').implode(', ', $escaped).')',
			'raw' => FALSE,
		);
		return $this;
	}

	protected function _like($field, $match, $type, $side)
	{
		$prefix = $this->_clause_prefix($type);
		$match = $this->conn_id->real_escape_string((string) $match);
		if ($side === 'before')
		{
			$like = "'%".$match."'";
		}
		elseif ($side === 'after')
		{
			$like = "'".$match."%'";
		}
		else
		{
			$like = "'%".$match."%'";
		}
		$this->qb_where[] = array('sql' => $prefix.$this->protect_identifiers($field).' LIKE '.$like, 'raw' => FALSE);
		return $this;
	}

	protected function _compile_select()
	{
		$select = empty($this->qb_select) ? '*' : implode(', ', $this->qb_select);
		$from = empty($this->qb_from) ? '' : implode(', ', $this->qb_from);
		$sql = 'SELECT '.$select.' FROM '.$from;
		if ( ! empty($this->qb_join))
		{
			$sql .= ' '.implode(' ', $this->qb_join);
		}
		$sql .= $this->_compile_where();
		if ( ! empty($this->qb_group))
		{
			$sql .= ' GROUP BY '.implode(', ', $this->qb_group);
		}
		if ( ! empty($this->qb_order))
		{
			$sql .= ' ORDER BY '.implode(', ', $this->qb_order);
		}
		if ($this->qb_limit !== NULL)
		{
			$sql .= ' LIMIT '.$this->qb_limit;
			if ($this->qb_offset !== NULL)
			{
				$sql .= ' OFFSET '.$this->qb_offset;
			}
		}
		return $sql;
	}

	protected function _compile_where()
	{
		if (empty($this->qb_where))
		{
			return '';
		}
		$sql = ' WHERE ';
		foreach ($this->qb_where as $i => $clause)
		{
			$sql .= $clause['sql'].' ';
		}
		return $sql;
	}

	protected function _reset_select()
	{
		$this->qb_select = array();
		$this->qb_from = array();
		$this->qb_join = array();
		$this->qb_where = array();
		$this->qb_like = array();
		$this->qb_group = array();
		$this->qb_order = array();
		$this->qb_limit = NULL;
		$this->qb_offset = NULL;
		$this->qb_group_stack = array();
	}
}
