<?php

/**
 * NoteModel
 * This is basically a simple CRUD (Create/Read/Update/Delete) demonstration.
 */
class NoteModel
{
    /**
     * Get all notes (notes are just example data that the user has created)
     * @return array an array with several objects (the results)
     */
    public static function getAllNotes()
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $sql = "SELECT user_id, note_id, note_text FROM notes WHERE user_id = :user_id";
        $query = $database->prepare($sql);
        $query->execute(array(':user_id' => Session::get('user_id')));

        // fetchAll() is the PDO method that gets all result rows
        return $query->fetchAll();
    }

    /**
     * Get a single note
     * @param int $note_id id of the specific note
     * @return object a single object (the result)
     */
    /* ===== OLD VERSION WITH PDO (kept for comparison) =====
    public static function getNote($note_id)
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $sql = "SELECT user_id, note_id, note_text FROM notes WHERE user_id = :user_id AND note_id = :note_id LIMIT 1";
        $query = $database->prepare($sql);
        $query->execute(array(':user_id' => Session::get('user_id'), ':note_id' => $note_id));

        // fetch() is the PDO method that gets a single result
        return $query->fetch();
    }
    ===== END OF OLD PDO VERSION ===== */

    // ===== NEW VERSION WITH MYSQLI =====
    public static function getNote($note_id)
    {
        $database = DatabaseFactory::getFactory()->getConnectionMysqli();

        // mysqli uses ? as placeholders (no named placeholders like :user_id)
        $sql = "SELECT user_id, note_id, note_text FROM notes WHERE user_id = ? AND note_id = ? LIMIT 1";
        $query = $database->prepare($sql);

        // bind_param needs variables (passed by reference), "ii" = two integers
        $user_id = (int) Session::get('user_id');
        $note_id = (int) $note_id;
        $query->bind_param("ii", $user_id, $note_id);
        $query->execute();

        // get_result() gives the result set, fetch_object() gets a single row as object
        $result = $query->get_result();
        $note = $result->fetch_object();

        $result->free();
        $query->close();

        // fetch_object() returns null if nothing was found, PDO's fetch() returned false -> keep it the same
        return $note ? $note : false;
    }

    /**
     * Get a single note via the stored procedure sp_get_note (see sql/getNote_procedure.sql)
     * @param int $note_id id of the specific note
     * @return object|false a single object (the result) or false if nothing was found
     */
    public static function getNoteProcedure($note_id)
    {
        $database = DatabaseFactory::getFactory()->getConnectionMysqli();

        // call the stored procedure, again with ? placeholders
        $query = $database->prepare("CALL sp_get_note(?, ?)");

        $user_id = (int) Session::get('user_id');
        $note_id = (int) $note_id;
        $query->bind_param("ii", $user_id, $note_id);
        $query->execute();

        // first result set = the SELECT inside the procedure
        $result = $query->get_result();
        $note = $result->fetch_object();
        $result->free();

        // a CALL always sends an extra (status) result set at the end -> fetch all remaining ones,
        // otherwise the next query on this connection fails with "Commands out of sync"
        while ($query->more_results() && $query->next_result()) {
            $extra = $query->get_result();
            if ($extra) {
                $extra->free();
            }
        }

        $query->close();

        return $note ? $note : false;
    }

    /**
     * Set a note (create a new one)
     * @param string $note_text note text that will be created
     * @return bool feedback (was the note created properly ?)
     */
    public static function createNote($note_text)
    {
        if (!$note_text || strlen($note_text) == 0) {
            Session::add('feedback_negative', Text::get('FEEDBACK_NOTE_CREATION_FAILED'));
            return false;
        }

        $database = DatabaseFactory::getFactory()->getConnection();

        $sql = "INSERT INTO notes (note_text, user_id) VALUES (:note_text, :user_id)";
        $query = $database->prepare($sql);
        $query->execute(array(':note_text' => $note_text, ':user_id' => Session::get('user_id')));

        if ($query->rowCount() == 1) {
            return true;
        }

        // default return
        Session::add('feedback_negative', Text::get('FEEDBACK_NOTE_CREATION_FAILED'));
        return false;
    }

    /**
     * Update an existing note
     * @param int $note_id id of the specific note
     * @param string $note_text new text of the specific note
     * @return bool feedback (was the update successful ?)
     */
    public static function updateNote($note_id, $note_text)
    {
        if (!$note_id || !$note_text) {
            return false;
        }

        $database = DatabaseFactory::getFactory()->getConnection();

        $sql = "UPDATE notes SET note_text = :note_text WHERE note_id = :note_id AND user_id = :user_id LIMIT 1";
        $query = $database->prepare($sql);
        $query->execute(array(':note_id' => $note_id, ':note_text' => $note_text, ':user_id' => Session::get('user_id')));

        if ($query->rowCount() == 1) {
            return true;
        }

        Session::add('feedback_negative', Text::get('FEEDBACK_NOTE_EDITING_FAILED'));
        return false;
    }

    /**
     * Delete a specific note
     * @param int $note_id id of the note
     * @return bool feedback (was the note deleted properly ?)
     */
    public static function deleteNote($note_id)
    {
        if (!$note_id) {
            return false;
        }

        $database = DatabaseFactory::getFactory()->getConnection();

        $sql = "DELETE FROM notes WHERE note_id = :note_id AND user_id = :user_id LIMIT 1";
        $query = $database->prepare($sql);
        $query->execute(array(':note_id' => $note_id, ':user_id' => Session::get('user_id')));

        if ($query->rowCount() == 1) {
            return true;
        }

        // default return
        Session::add('feedback_negative', Text::get('FEEDBACK_NOTE_DELETION_FAILED'));
        return false;
    }
}
