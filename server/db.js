import fs from 'node:fs';
import mysql from 'mysql2/promise';

const env = process.env;
const host = env.DB_HOST || env.MYSQLHOST || '127.0.0.1';
export const options = {
  host,
  port: Number(env.DB_PORT || env.MYSQLPORT || 3306),
  user: env.DB_USER || env.MYSQLUSER || 'root',
  password: env.DB_PASS ?? env.MYSQLPASSWORD ?? '',
  database: env.DB_NAME || env.MYSQLDATABASE || 'hms',
  dateStrings: true,
  charset: 'utf8mb4',
  ssl: env.DB_CA_FILE ? { ca: fs.readFileSync(env.DB_CA_FILE), verifyIdentity: true } : undefined,
};
export const db = mysql.createPool(options);
export const query = async (sql, args = [], connection = db) => (await connection.execute(sql, args))[0];
export const one = async (sql, args, connection) => (await query(sql, args, connection))[0];

export async function transaction(work) {
  const connection = await db.getConnection();
  try {
    await connection.beginTransaction();
    const result = await work(connection);
    await connection.commit();
    return result;
  } catch (error) {
    await connection.rollback();
    throw error;
  } finally {
    connection.release();
  }
}

export async function migrate() {
  await query(`CREATE TABLE IF NOT EXISTS app_sessions (
    token CHAR(64) PRIMARY KEY, role VARCHAR(10) NOT NULL, account_id INT NOT NULL,
    log_id INT, expires_at DATETIME NOT NULL, INDEX (expires_at)
  ) ENGINE=InnoDB`);
  await query(`CREATE TABLE IF NOT EXISTS app_password_resets (
    token CHAR(64) PRIMARY KEY, role VARCHAR(10) NOT NULL, account_id INT NOT NULL,
    expires_at DATETIME NOT NULL, INDEX (role, account_id)
  ) ENGINE=InnoDB`);
  await query(`CREATE TABLE IF NOT EXISTS app_reminders (
    alert_id INT PRIMARY KEY, appointment_id INT NOT NULL, INDEX (appointment_id)
  ) ENGINE=InnoDB`);
  await query(`CREATE TABLE IF NOT EXISTS app_appointment_outcomes (
    appointment_id INT PRIMARY KEY, outcome ENUM('Completed','No-show') NOT NULL
  ) ENGINE=InnoDB`);
  await query(`CREATE TABLE IF NOT EXISTS app_record_owners (
    record_id INT PRIMARY KEY, account_id INT, INDEX (account_id)
  ) ENGINE=InnoDB`);
  await query(`INSERT IGNORE INTO app_record_owners (record_id,account_id)
    SELECT p.ID,CASE WHEN COUNT(u.id)=1 THEN MIN(u.id) ELSE NULL END
    FROM tblpatient p LEFT JOIN users u ON u.email=p.PatientEmail
    LEFT JOIN app_record_owners r ON r.record_id=p.ID
    WHERE r.record_id IS NULL GROUP BY p.ID`);
}
