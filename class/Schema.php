<?php

/**
 * Brings the tables of an older version (0.x) to the current structure. Every step first looks whether it is needed,
 * so the update can run again without changing anything. The statements are fixed text (table and column names of the
 * module); no request or stored data goes into them, because DDL cannot take bound values.
 */
class mod_ccenter_Schema
{
    /** @var string[] report lines for the update screen */
    private $report = [];

    /** @return string[] */
    public static function run()
    {
        $schema = new self();
        $schema->ensureLogTable();
        $schema->ensureColumn('ccenter_message', 'ctime', 'INT DEFAULT 0 NOT NULL', 'touid');
        if ($schema->ensureColumn('ccenter_message', 'atime', 'INT DEFAULT 0 NOT NULL', 'mtime')) {
            icms::$xoopsDB->queryF('UPDATE ' . icms::$xoopsDB->prefix('ccenter_message') . ' SET atime=ctime'); // last access starts as the creation time
        }
        $schema->renameRedirectColumn();
        $schema->widenEmail();
        return $schema->report;
    }

    private function say($line)
    {
        if (!$this->report) {
            $this->report[] = 'Update Database...';
        }
        $this->report[] = '&nbsp;&nbsp; ' . $line;
    }

    private function db()
    {
        return icms::$xoopsDB;
    }

    private function tableExists($table)
    {
        $res = $this->db()->query('SHOW TABLES LIKE ' . $this->db()->quoteString($this->db()->prefix($table)));
        return $res && $this->db()->getRowsNum($res) > 0;
    }

    /** @return array|null the SHOW COLUMNS row of the column, null when the column does not exist */
    private function column($table, $column)
    {
        $res = $this->db()->query('SHOW COLUMNS FROM ' . $this->db()->prefix($table) . ' LIKE ' . $this->db()->quoteString($column));
        $row = $res ? $this->db()->fetchArray($res) : false;
        return $row ?: null;
    }

    public function ensureLogTable()
    {
        if ($this->tableExists('ccenter_log')) {
            return false;
        }
        $this->say('Add new table: <b>ccenter_log</b>');
        return (bool) $this->db()->queryF('CREATE TABLE ' . $this->db()->prefix('ccenter_log') . " (
  logid  int(8) unsigned NOT NULL auto_increment,
  ltime  int(10) NOT NULL default '0',
  fidref int(8) NOT NULL default '0',
  midref int(8) NOT NULL default '0',
  euid int(8) NOT NULL default '0',
  comment tinytext,
  PRIMARY KEY  (logid)
)");
    }

    /** @return bool whether the column was added */
    public function ensureColumn($table, $column, $definition, $after)
    {
        if ($this->column($table, $column) !== null) {
            return false;
        }
        $full = $this->db()->prefix($table);
        $ok = $this->db()->queryF("ALTER TABLE $full ADD $column $definition AFTER $after");
        $this->say($ok ? "Add new field: <b>$full.$column</b>" : "Could not add field <b>$full.$column</b>");
        return (bool) $ok;
    }

    /** Version 0.90: the "redirect" column became part of the option variables. */
    public function renameRedirectColumn()
    {
        if ($this->column('ccenter_form', 'redirect') === null || $this->column('ccenter_form', 'optvars') !== null) {
            return;
        }
        $form = $this->db()->prefix('ccenter_form');
        if ($this->db()->queryF("ALTER TABLE $form CHANGE redirect optvars TEXT")) {
            $this->db()->queryF("UPDATE $form SET optvars=concat('redirect=', optvars) WHERE optvars<>''");
            $this->say("Change '<b>redirect</b>' field to '<b>optvars</b>' in ccenter_form table");
        }
    }

    /** Version 0.9x: e-mail addresses may be 256 characters long. */
    public function widenEmail()
    {
        $row = $this->column('ccenter_message', 'email');
        if ($row === null || !preg_match('/^varchar\((\d+)\)/i', (string) $row['Type'], $m) || (int) $m[1] >= 256) {
            return;
        }
        $ok = $this->db()->queryF('ALTER TABLE ' . $this->db()->prefix('ccenter_message') . ' CHANGE email email VARCHAR(256)');
        $this->say($ok ? "Fix '<b>email</b>' field length to <b>256</b>" : "Fail to change '<b>email</b>' field length");
    }
}
