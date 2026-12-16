-- Stored Procedure: sp_get_note
-- Returns a single note of a specific user (same query as NoteModel::getNote()).
-- Run this in phpMyAdmin (database "huge" -> tab "SQL").

USE `huge`;

DROP PROCEDURE IF EXISTS sp_get_note;

DELIMITER //

CREATE PROCEDURE sp_get_note(IN p_user_id INT, IN p_note_id INT)
BEGIN
    SELECT user_id, note_id, note_text
    FROM notes
    WHERE user_id = p_user_id AND note_id = p_note_id
    LIMIT 1;
END //

DELIMITER ;

-- Test (replace 1 and 1 with a real user_id and note_id from your notes table):
-- CALL sp_get_note(1, 1);
