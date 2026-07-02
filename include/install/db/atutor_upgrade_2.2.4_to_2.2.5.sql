# ATutor Upgrade SQL: 2.2.4 to 2.2.5
# Add DEFAULT CURRENT_TIMESTAMP to admin_log.time to prevent NULL insert errors
# under MySQL strict mode.

ALTER TABLE `admin_log` MODIFY `time` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
