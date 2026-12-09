<?php
/* Database connection + automatic schema creation. */

function db(){
  static $pdo = null;
  if($pdo) return $pdo;
  checkSetupComplete();
  try{
    if(DB_DRIVER === 'sqlite'){
      $dir = dirname(DB_SQLITE_PATH);
      if(!is_dir($dir)) @mkdir($dir, 0750, true);
      $pdo = new PDO('sqlite:' . DB_SQLITE_PATH);
      $pdo->exec('PRAGMA journal_mode=WAL');
      $pdo->exec('PRAGMA foreign_keys=ON');
    } else {
      $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
      $pdo = new PDO($dsn, DB_USER, DB_PASS);
      $pdo->exec("SET sql_mode='STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
  }catch(PDOException $e){
    portalLogException('database connection failed', $e);
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
      'ok' => false,
      'error' => 'database_unavailable',
      'message' => 'The service cannot reach its database. Please try again later.'
    ]);
    exit;
  }
  return $pdo;
}

function isMysql(){ return DB_DRIVER !== 'sqlite'; }

function newsletterSchemaStatements(){
  if(isMysql()){
    $engine = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    return [
      "CREATE TABLE IF NOT EXISTS rate_limit (
        rkey VARCHAR(128) NOT NULL PRIMARY KEY,
        hits INT NOT NULL DEFAULT 0,
        window_start BIGINT NOT NULL
      ) $engine",
      "CREATE TABLE IF NOT EXISTS newsletter_subscribers (
        id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(254) NOT NULL,
        email_hash CHAR(64) NOT NULL,
        subscribed_at BIGINT NOT NULL,
        consent TINYINT NOT NULL DEFAULT 0,
        consent_at BIGINT NULL,
        status VARCHAR(16) NOT NULL DEFAULT 'subscribed',
        unsubscribed_at BIGINT NULL,
        unsubscribe_token_hash CHAR(64) NOT NULL,
        UNIQUE KEY uq_newsletter_email_hash (email_hash),
        UNIQUE KEY uq_newsletter_unsubscribe_token (unsubscribe_token_hash),
        KEY ix_newsletter_status_subscribed (status, subscribed_at)
      ) $engine",
    ];
  }
  return [
    "CREATE TABLE IF NOT EXISTS rate_limit (rkey TEXT PRIMARY KEY, hits INTEGER NOT NULL DEFAULT 0, window_start INTEGER NOT NULL)",
    "CREATE TABLE IF NOT EXISTS newsletter_subscribers (id INTEGER PRIMARY KEY AUTOINCREMENT, email TEXT NOT NULL, email_hash TEXT NOT NULL UNIQUE, subscribed_at INTEGER NOT NULL, consent INTEGER NOT NULL DEFAULT 0, consent_at INTEGER, status TEXT NOT NULL DEFAULT 'subscribed', unsubscribed_at INTEGER, unsubscribe_token_hash TEXT NOT NULL UNIQUE)",
    "CREATE INDEX IF NOT EXISTS ix_newsletter_status_subscribed ON newsletter_subscribers(status, subscribed_at)",
  ];
}

function blogCommentsSchemaStatements(){
  if(isMysql()){
    return [
      "CREATE TABLE IF NOT EXISTS blog_comments (
        id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        article_slug VARCHAR(191) NOT NULL,
        visitor_name VARCHAR(100) NOT NULL,
        visitor_email VARCHAR(254) NULL,
        comment_text TEXT NOT NULL,
        created_at BIGINT NOT NULL,
        published_at BIGINT NULL,
        updated_at BIGINT NULL,
        status VARCHAR(16) NOT NULL DEFAULT 'pending',
        parent_id BIGINT NULL,
        admin_id VARCHAR(64) NULL,
        KEY ix_blog_comments_article_status (article_slug, status, parent_id, created_at),
        KEY ix_blog_comments_parent (parent_id),
        CONSTRAINT fk_blog_comments_parent FOREIGN KEY (parent_id) REFERENCES blog_comments(id) ON DELETE CASCADE
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
  }
  return [
    "CREATE TABLE IF NOT EXISTS blog_comments (id INTEGER PRIMARY KEY AUTOINCREMENT, article_slug TEXT NOT NULL, visitor_name TEXT NOT NULL, visitor_email TEXT, comment_text TEXT NOT NULL, created_at INTEGER NOT NULL, published_at INTEGER, updated_at INTEGER, status TEXT NOT NULL DEFAULT 'pending', parent_id INTEGER REFERENCES blog_comments(id) ON DELETE CASCADE, admin_id TEXT)",
    "CREATE INDEX IF NOT EXISTS ix_blog_comments_article_status ON blog_comments(article_slug, status, parent_id, created_at)",
    "CREATE INDEX IF NOT EXISTS ix_blog_comments_parent ON blog_comments(parent_id)"
  ];
}

function ensureNewsletterSchema(){
  $pdo = db();
  foreach(newsletterSchemaStatements() as $sql) $pdo->exec($sql);
}

/* Validate the private server configuration before attempting a database connection. */
function checkSetupComplete(){
  $problems = [];
  if(DB_DRIVER !== 'sqlite'){
    if(DB_HOST === '' || DB_PORT < 1 || DB_PORT > 65535
      || DB_NAME === '' || DB_USER === '' || DB_PASS === ''){
      $problems[] = 'MySQL connection settings are missing or invalid in the server-side configuration.';
    }
  }
  if(strlen(APP_SECRET) < 32){
    $problems[] = 'FD_APP_SECRET must be a random value of at least 32 characters in the server-side configuration.';
  }
  if($problems){
    error_log('FineDots server configuration is incomplete: ' . implode(' ', $problems));
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
      'ok' => false,
      'error' => 'setup_incomplete',
      'message' => 'The portal server configuration is incomplete. Contact the site administrator.',
      'fix' => $problems,
      'seeAlso' => 'INSTALL.md, step 3'
    ], JSON_PRETTY_PRINT);
    exit;
  }
}

/* ---- schema ---------------------------------------------------------- */
function schemaStatements(){
  if(isMysql()){
    $J = 'LONGTEXT';  $E = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    return [
      "CREATE TABLE IF NOT EXISTS settings (
        skey VARCHAR(64) NOT NULL PRIMARY KEY,
        doc $J NOT NULL,
        version INT NOT NULL DEFAULT 1,
        updated_at BIGINT NOT NULL DEFAULT 0,
        updated_by VARCHAR(64) NULL
      ) $E",

      "CREATE TABLE IF NOT EXISTS employees (
        id VARCHAR(64) NOT NULL PRIMARY KEY,
        name VARCHAR(160) NOT NULL DEFAULT '',
        email VARCHAR(190) NULL,
        mobile VARCHAR(20) NULL,
        department VARCHAR(120) NULL,
        designation VARCHAR(120) NULL,
        role_name VARCHAR(120) NULL,
        manager_id VARCHAR(64) NULL,
        emp_type VARCHAR(24) NOT NULL DEFAULT 'fulltime',
        dob DATE NULL,
        doj DATE NULL,
        active TINYINT NOT NULL DEFAULT 1,
        doc $J NOT NULL,
        version INT NOT NULL DEFAULT 1,
        updated_at BIGINT NOT NULL DEFAULT 0,
        updated_by VARCHAR(64) NULL,
        deleted_at BIGINT NULL,
        UNIQUE KEY uq_emp_email (email),
        KEY ix_emp_mgr (manager_id),
        KEY ix_emp_dept (department),
        KEY ix_emp_upd (updated_at)
      ) $E",

      "CREATE TABLE IF NOT EXISTS managers (
        mid VARCHAR(64) NOT NULL PRIMARY KEY,
        name VARCHAR(160) NOT NULL DEFAULT '',
        email VARCHAR(190) NULL,
        dept VARCHAR(120) NULL,
        team $J NULL,
        active TINYINT NOT NULL DEFAULT 1,
        version INT NOT NULL DEFAULT 1,
        updated_at BIGINT NOT NULL DEFAULT 0,
        UNIQUE KEY uq_mgr_email (email)
      ) $E",

      "CREATE TABLE IF NOT EXISTS users (
        uid VARCHAR(64) NOT NULL PRIMARY KEY,
        role VARCHAR(16) NOT NULL,
        ref_id VARCHAR(64) NULL,
        email VARCHAR(190) NULL,
        pin_hash VARCHAR(255) NULL,
        active TINYINT NOT NULL DEFAULT 1,
        failed_attempts INT NOT NULL DEFAULT 0,
        locked_until BIGINT NULL,
        last_login BIGINT NULL,
        created_at BIGINT NOT NULL DEFAULT 0,
        KEY ix_user_role (role),
        KEY ix_user_email (email)
      ) $E",

      "CREATE TABLE IF NOT EXISTS sessions (
        token_hash CHAR(64) NOT NULL PRIMARY KEY,
        uid VARCHAR(64) NOT NULL,
        role VARCHAR(16) NOT NULL,
        ref_id VARCHAR(64) NULL,
        csrf CHAR(32) NOT NULL,
        created_at BIGINT NOT NULL,
        last_seen BIGINT NOT NULL,
        expires_at BIGINT NOT NULL,
        ip VARCHAR(45) NULL,
        ua VARCHAR(255) NULL,
        KEY ix_sess_uid (uid),
        KEY ix_sess_exp (expires_at)
      ) $E",

      "CREATE TABLE IF NOT EXISTS otp_codes (
        id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        identifier VARCHAR(190) NOT NULL,
        purpose VARCHAR(24) NOT NULL DEFAULT 'login',
        code_hash VARCHAR(255) NOT NULL,
        expires_at BIGINT NOT NULL,
        attempts INT NOT NULL DEFAULT 0,
        consumed TINYINT NOT NULL DEFAULT 0,
        last_sent_at BIGINT NOT NULL DEFAULT 0,
        created_at BIGINT NOT NULL,
        ip VARCHAR(45) NULL,
        KEY ix_otp_id (identifier, purpose, consumed)
      ) $E",

      "CREATE TABLE IF NOT EXISTS mail_log (
        id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ts BIGINT NOT NULL,
        to_email VARCHAR(190) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        body $J NOT NULL,
        sent TINYINT NOT NULL DEFAULT 0,
        error VARCHAR(255) NULL,
        KEY ix_mail_ts (ts)
      ) $E",

      "CREATE TABLE IF NOT EXISTS audit_log (
        id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ts BIGINT NOT NULL,
        uid VARCHAR(64) NULL,
        role VARCHAR(16) NULL,
        action VARCHAR(64) NOT NULL,
        target VARCHAR(128) NULL,
        detail $J NULL,
        ip VARCHAR(45) NULL,
        KEY ix_audit_ts (ts),
        KEY ix_audit_target (target)
      ) $E",

      ...newsletterSchemaStatements(),
      ...blogCommentsSchemaStatements(),
    ];
  }
  /* SQLite (used for local testing) */
  return [
    "CREATE TABLE IF NOT EXISTS settings (skey TEXT PRIMARY KEY, doc TEXT NOT NULL, version INTEGER NOT NULL DEFAULT 1, updated_at INTEGER NOT NULL DEFAULT 0, updated_by TEXT)",
    "CREATE TABLE IF NOT EXISTS employees (id TEXT PRIMARY KEY, name TEXT NOT NULL DEFAULT '', email TEXT, mobile TEXT, department TEXT, designation TEXT, role_name TEXT, manager_id TEXT, emp_type TEXT NOT NULL DEFAULT 'fulltime', dob TEXT, doj TEXT, active INTEGER NOT NULL DEFAULT 1, doc TEXT NOT NULL, version INTEGER NOT NULL DEFAULT 1, updated_at INTEGER NOT NULL DEFAULT 0, updated_by TEXT, deleted_at INTEGER)",
    "CREATE UNIQUE INDEX IF NOT EXISTS uq_emp_email ON employees(email)",
    "CREATE INDEX IF NOT EXISTS ix_emp_upd ON employees(updated_at)",
    "CREATE TABLE IF NOT EXISTS managers (mid TEXT PRIMARY KEY, name TEXT NOT NULL DEFAULT '', email TEXT NOT NULL, dept TEXT, team TEXT, active INTEGER NOT NULL DEFAULT 1, version INTEGER NOT NULL DEFAULT 1, updated_at INTEGER NOT NULL DEFAULT 0)",
    "CREATE UNIQUE INDEX IF NOT EXISTS uq_mgr_email ON managers(email)",
    "CREATE TABLE IF NOT EXISTS users (uid TEXT PRIMARY KEY, role TEXT NOT NULL, ref_id TEXT, email TEXT, pin_hash TEXT, active INTEGER NOT NULL DEFAULT 1, failed_attempts INTEGER NOT NULL DEFAULT 0, locked_until INTEGER, last_login INTEGER, created_at INTEGER NOT NULL DEFAULT 0)",
    "CREATE TABLE IF NOT EXISTS sessions (token_hash TEXT PRIMARY KEY, uid TEXT NOT NULL, role TEXT NOT NULL, ref_id TEXT, csrf TEXT NOT NULL, created_at INTEGER NOT NULL, last_seen INTEGER NOT NULL, expires_at INTEGER NOT NULL, ip TEXT, ua TEXT)",
    "CREATE TABLE IF NOT EXISTS otp_codes (id INTEGER PRIMARY KEY AUTOINCREMENT, identifier TEXT NOT NULL, purpose TEXT NOT NULL DEFAULT 'login', code_hash TEXT NOT NULL, expires_at INTEGER NOT NULL, attempts INTEGER NOT NULL DEFAULT 0, consumed INTEGER NOT NULL DEFAULT 0, last_sent_at INTEGER NOT NULL DEFAULT 0, created_at INTEGER NOT NULL, ip TEXT)",
    "CREATE TABLE IF NOT EXISTS mail_log (id INTEGER PRIMARY KEY AUTOINCREMENT, ts INTEGER NOT NULL, to_email TEXT NOT NULL, subject TEXT NOT NULL, body TEXT NOT NULL, sent INTEGER NOT NULL DEFAULT 0, error TEXT)",
    "CREATE TABLE IF NOT EXISTS audit_log (id INTEGER PRIMARY KEY AUTOINCREMENT, ts INTEGER NOT NULL, uid TEXT, role TEXT, action TEXT NOT NULL, target TEXT, detail TEXT, ip TEXT)",
    ...newsletterSchemaStatements(),
    ...blogCommentsSchemaStatements(),
  ];
}

/* Columns this app needs that may not exist yet on an installation created by an
   earlier version of this project. Each entry is checked individually and only
   added if missing — safe to run on every request, does nothing on a database
   that already has it, and never touches or drops existing data. This is what
   actually upgrades an old install; CREATE TABLE IF NOT EXISTS alone does not,
   since it has no effect on a table that already exists in an older shape. */
function migrationColumns(){
  $text = isMysql() ? 'LONGTEXT' : 'TEXT';
  return [
    ['employees', 'email',      isMysql() ? "VARCHAR(190) NULL" : "TEXT"],
    ['employees', 'deleted_at', isMysql() ? "BIGINT NULL" : "INTEGER"],
    ['managers',  'email',      isMysql() ? "VARCHAR(190) NULL" : "TEXT"],
    ['users',     'email',      isMysql() ? "VARCHAR(190) NULL" : "TEXT"],
    ['otp_codes', 'purpose',      isMysql() ? "VARCHAR(24) NOT NULL DEFAULT 'login'" : "TEXT NOT NULL DEFAULT 'login'"],
    ['otp_codes', 'last_sent_at', isMysql() ? "BIGINT NOT NULL DEFAULT 0" : "INTEGER NOT NULL DEFAULT 0"],
    // Password-based login: every account (HR, manager, employee) signs in with a
    // human-chosen Employee ID (e.g. EMP001, MGR001, HR001) plus a password, instead
    // of email + OTP. This column is the login identifier; it is intentionally
    // separate from `uid` (the internal key) and from `ref_id` (the employee/manager
    // row this account belongs to).
    ['users', 'emp_id', isMysql() ? "VARCHAR(32) NULL" : "TEXT"],
  ];
}
function columnExists($pdo, $table, $column){
  if(isMysql()){
    $st = $pdo->prepare("SELECT COUNT(*) c FROM information_schema.columns
                         WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?");
    $st->execute([$table, $column]);
    return (int)$st->fetch()['c'] > 0;
  }
  $st = $pdo->query("PRAGMA table_info($table)");
  foreach($st->fetchAll() as $row){ if($row['name'] === $column) return true; }
  return false;
}
function runMigrations(){
  $pdo = db();
  foreach(migrationColumns() as [$table, $column, $definition]){
    try{
      $exists = $pdo->query("SELECT COUNT(*) c FROM information_schema.tables
                             WHERE table_schema = DATABASE() AND table_name = '$table'");
    }catch(Throwable $e){ continue; } // not MySQL, or table genuinely absent — schemaStatements() will create it
    if(!columnExists($pdo, $table, $column)){
      try{
        if(isMysql()){
          $pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
        } else {
          $pdo->exec("ALTER TABLE $table ADD COLUMN $column $definition");
        }
      }catch(Throwable $e){ /* another request may have already added it a moment ago — fine either way */ }
    }
  }
  // Login no longer requires an email at all (Employee ID + password instead), but
  // an install created by the earlier email-based version has `managers.email` set
  // NOT NULL — that would reject every new manager HR tries to add without an
  // email. Relax it if still present, without touching any existing data.
  try{
    if(isMysql()){
      $col = $pdo->query("SELECT is_nullable FROM information_schema.columns
                          WHERE table_schema = DATABASE() AND table_name='managers' AND column_name='email'")->fetch();
      // information_schema column names come back uppercase on MySQL — check both cases
      // rather than relying on one, so this cannot silently misfire on a different setup.
      $nullable = $col ? ($col['is_nullable'] ?? $col['IS_NULLABLE'] ?? 'YES') : 'YES';
      if($nullable === 'NO'){
        $pdo->exec("ALTER TABLE managers MODIFY COLUMN email VARCHAR(190) NULL");
      }
    }
  }catch(Throwable $e){ /* non-fatal — worst case, email stays required on very old installs */ }

  // A table created before email logins existed had `mobile` as the unique
  // sign-in key. The unique constraint on email is what the new login logic
  // actually depends on — add it if an old install doesn't have it yet.
  try{
    if(isMysql()){
      $idx = $pdo->query("SELECT COUNT(*) c FROM information_schema.statistics
                          WHERE table_schema = DATABASE() AND table_name='employees' AND index_name='uq_emp_email'")->fetch()['c'];
      if(!$idx) $pdo->exec("ALTER TABLE employees ADD UNIQUE KEY uq_emp_email (email)");
      $idx2 = $pdo->query("SELECT COUNT(*) c FROM information_schema.statistics
                           WHERE table_schema = DATABASE() AND table_name='managers' AND index_name='uq_mgr_email'")->fetch()['c'];
      if(!$idx2) $pdo->exec("ALTER TABLE managers ADD UNIQUE KEY uq_mgr_email (email)");
      $idx3 = $pdo->query("SELECT COUNT(*) c FROM information_schema.statistics
                           WHERE table_schema = DATABASE() AND table_name='users' AND index_name='uq_users_empid'")->fetch()['c'];
      if(!$idx3) $pdo->exec("ALTER TABLE users ADD UNIQUE KEY uq_users_empid (emp_id)");
    }
  }catch(Throwable $e){ /* if two employees share a blank email this can legitimately fail until HR fixes the data — non-fatal */ }
}

function ensureSchema(){
  $pdo = db();
  foreach(schemaStatements() as $sql){ $pdo->exec($sql); }
  runMigrations();
  // Seed the HR/admin account on a fresh database. Login is Employee ID + password —
  // the bootstrap values below are only used the very first time the database is
  // created; change them from inside the portal immediately after first sign-in.
  $n = $pdo->query("SELECT COUNT(*) c FROM users WHERE role='admin'")->fetch()['c'];
  if(!$n && BOOTSTRAP_ADMIN_EMPID !== '' && BOOTSTRAP_ADMIN_PASSWORD !== ''){
    $st = $pdo->prepare("INSERT INTO users (uid, role, ref_id, emp_id, email, pin_hash, active, created_at)
                         VALUES ('admin','admin',NULL,?,?,?,1,?)");
    $st->execute([
      strtoupper(trim(BOOTSTRAP_ADMIN_EMPID)),
      BOOTSTRAP_ADMIN_EMAIL !== '' ? strtolower(trim(BOOTSTRAP_ADMIN_EMAIL)) : null,
      password_hash(BOOTSTRAP_ADMIN_PASSWORD, PASSWORD_DEFAULT),
      nowMs()
    ]);
  } elseif($n && BOOTSTRAP_ADMIN_EMPID !== '' && BOOTSTRAP_ADMIN_PASSWORD !== ''){
    // An admin row exists (from an earlier version of this app) but may not have an
    // emp_id yet — fill it in without touching anything else, so login still works
    // after upgrading from the email-only version.
    $chk = $pdo->query("SELECT emp_id FROM users WHERE uid='admin'")->fetch();
    if($chk && empty($chk['emp_id'])){
      // Also reset the password in this case: an install upgrading from the
      // email/PIN-only versions has no usable password hash yet, so without this
      // HR would be locked out with no way in. This only fires once, the moment
      // emp_id is empty — after that first login, HR should change it.
      $pdo->prepare("UPDATE users SET emp_id=?, pin_hash=?, failed_attempts=0, locked_until=NULL WHERE uid='admin'")
          ->execute([strtoupper(trim(BOOTSTRAP_ADMIN_EMPID)), password_hash(BOOTSTRAP_ADMIN_PASSWORD, PASSWORD_DEFAULT)]);
    }
  }
  // seed default settings
  foreach(defaultSettings() as $k => $v){
    $st = $pdo->prepare("SELECT COUNT(*) c FROM settings WHERE skey=?");
    $st->execute([$k]);
    if(!$st->fetch()['c']){
      $ins = $pdo->prepare("INSERT INTO settings (skey, doc, version, updated_at, updated_by) VALUES (?,?,1,?, 'system')");
      $ins->execute([$k, json_encode($v, JSON_UNESCAPED_UNICODE), nowMs()]);
    }
  }
}

function defaultSettings(){
  return json_decode(<<<'JSON'
{
  "rolesConfig": {
    "weights": {
      "kpi": 0.6,
      "behaviour": 0.15,
      "attendance": 0.1,
      "eod": 0.15
    },
    "roles": {
      "Sales Engineer": [
        {
          "name": "Lead Sales & Conversion",
          "weight": 0.5
        },
        {
          "name": "Project-based Activities",
          "weight": 0.3
        },
        {
          "name": "Customer Follow-up & Relationship",
          "weight": 0.2
        }
      ],
      "Technical Head": [
        {
          "name": "Technical Support & Issue Resolution",
          "weight": 0.35
        },
        {
          "name": "Quality Control & Product Improvement",
          "weight": 0.3
        },
        {
          "name": "R&D / New Technology Initiatives",
          "weight": 0.2
        },
        {
          "name": "Technical Guidance to Team",
          "weight": 0.15
        }
      ],
      "Marketing In-charge": [
        {
          "name": "Campaign Execution & Results",
          "weight": 0.35
        },
        {
          "name": "Project-based Marketing Activities",
          "weight": 0.2
        },
        {
          "name": "Digital Marketing Activities",
          "weight": 0.25
        },
        {
          "name": "New Initiatives",
          "weight": 0.1
        },
        {
          "name": "Regular Activities",
          "weight": 0.1
        }
      ],
      "Accounts & Operations": [
        {
          "name": "Payment Management",
          "weight": 0.35
        },
        {
          "name": "Stationery & Inventory Management",
          "weight": 0.15
        },
        {
          "name": "Filing & Documentation",
          "weight": 0.3
        },
        {
          "name": "General Office Operations",
          "weight": 0.2
        }
      ],
      "Production In-charge": [
        {
          "name": "Service Completion & SLA",
          "weight": 0.35
        },
        {
          "name": "Customer / Site Support & Coordination",
          "weight": 0.3
        },
        {
          "name": "Production Team Management",
          "weight": 0.35
        }
      ],
      "Production Coordinator": [
        {
          "name": "Parcel & Logistics Management",
          "weight": 0.35
        },
        {
          "name": "Local Purchase Management",
          "weight": 0.3
        },
        {
          "name": "Production Coordination Support",
          "weight": 0.35
        }
      ],
      "Production Assistant": [
        {
          "name": "Local Work & Office Support",
          "weight": 0.3
        },
        {
          "name": "Production Unit Support",
          "weight": 0.3
        },
        {
          "name": "5S / Workplace Organization",
          "weight": 0.4
        }
      ]
    }
  },
  "leavePolicy": {
    "ot": {
      "multiplier": 1.5,
      "hoursPerDay": 8,
      "daysPerMonth": 26
    },
    "types": [
      {
        "name": "Sick Leave",
        "period": "year",
        "quota": 12,
        "mode": "range",
        "paid": true
      },
      {
        "name": "Casual Leave",
        "period": "month",
        "quota": 1,
        "mode": "range",
        "paid": true
      },
      {
        "name": "Permission (1 Hour)",
        "period": "month",
        "quota": 2,
        "mode": "hours",
        "paid": true
      },
      {
        "name": "Half-Day Leave",
        "period": "month",
        "quota": 1,
        "mode": "half",
        "paid": true
      },
      {
        "name": "Earned / Privilege Leave",
        "period": "year",
        "quota": 15,
        "mode": "range",
        "paid": true
      },
      {
        "name": "Compensatory Off",
        "period": "month",
        "quota": 0,
        "mode": "range",
        "paid": true
      },
      {
        "name": "Maternity Leave",
        "period": "year",
        "quota": 182,
        "mode": "range",
        "paid": true
      },
      {
        "name": "Paternity Leave",
        "period": "year",
        "quota": 5,
        "mode": "range",
        "paid": true
      },
      {
        "name": "Loss of Pay / Unpaid Leave",
        "period": "year",
        "quota": 999,
        "mode": "range",
        "paid": false
      }
    ]
  },
  "eodPolicy": {
    "shiftStart": "09:30",
    "shiftEnd": "18:30",
    "slotMinutes": 120,
    "cutoff": "23:00",
    "workWeek": "mon-sat",
    "onTimeWeight": 0.5,
    "categories": [
      "Production / Job work",
      "Customer site visit",
      "Service &  installation",
      "Quality check",
      "Purchase & vendor follow-up",
      "Documentation & filing",
      "Sales & lead follow-up",
      "Meeting / review",
      "Training",
      "Other"
    ]
  },
  "payExtras": {
    "incentiveTypes": [
      {
        "id": "inc_perf",
        "name": "Performance incentive",
        "defaultAmount": 0,
        "active": true
      },
      {
        "id": "inc_attend",
        "name": "Attendance & discipline incentive",
        "defaultAmount": 0,
        "active": true
      },
      {
        "id": "inc_target",
        "name": "Target / production incentive",
        "defaultAmount": 0,
        "active": true
      },
      {
        "id": "inc_referral",
        "name": "Referral bonus",
        "defaultAmount": 0,
        "active": true
      },
      {
        "id": "inc_spot",
        "name": "Spot award",
        "defaultAmount": 0,
        "active": true
      }
    ],
    "reimbTypes": [
      {
        "id": "rb_travel",
        "name": "Travel & conveyance",
        "capPerMonth": 0,
        "active": true
      },
      {
        "id": "rb_fuel",
        "name": "Fuel",
        "capPerMonth": 0,
        "active": true
      },
      {
        "id": "rb_food",
        "name": "Food & site allowance",
        "capPerMonth": 0,
        "active": true
      },
      {
        "id": "rb_phone",
        "name": "Mobile & internet",
        "capPerMonth": 0,
        "active": true
      },
      {
        "id": "rb_tools",
        "name": "Tools & materials",
        "capPerMonth": 0,
        "active": true
      },
      {
        "id": "rb_medical",
        "name": "Medical",
        "capPerMonth": 0,
        "active": true
      }
    ]
  },
  "companyData": {
    "notices": [],
    "holidays": []
  }
}
JSON
  , true);
}
