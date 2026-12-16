import { readFile } from 'node:fs/promises';
import mysql from 'mysql2/promise';
import { options } from './db.js';

const { database, ...connectionOptions } = options;
if (!/^[a-zA-Z0-9_]{1,64}$/.test(database)) throw new Error('Use a database name with letters, numbers and underscores.');
const connection = await mysql.createConnection({ ...connectionOptions, multipleStatements: true });
try {
  await connection.query(`CREATE DATABASE IF NOT EXISTS \`${database}\` CHARACTER SET utf8mb4`);
  await connection.changeUser({ database });
  const [tables] = await connection.query('SHOW TABLES');
  if (tables.length) throw new Error('Choose an empty database for the demo seed.');
  const dump = await readFile(new URL('../SQL File/hms_production.sql', import.meta.url), 'utf16le');
  await connection.query(dump.replace(/^\uFEFF/, ''));
  console.log(`Imported the demo database into ${database}.`);
} finally {
  await connection.end();
}
