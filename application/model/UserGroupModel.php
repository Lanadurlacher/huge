<?php

/**
 * UserGroupModel
 * Reads the user groups (names for users.user_account_type) from the table user_groups.
 */
class UserGroupModel
{
    /**
     * Gets all user groups, ordered by id
     *
     * @return array Array of objects with group_id and group_name
     */
    public static function getAllGroups()
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $query = $database->prepare("SELECT group_id, group_name FROM user_groups ORDER BY group_id");
        $query->execute();

        $groups = $query->fetchAll();
        array_walk_recursive($groups, 'Filter::XSSFilter');

        return $groups;
    }

    /**
     * Checks if a group with the given id exists
     *
     * @param int $groupId
     * @return bool
     */
    public static function groupExists($groupId)
    {
        $database = DatabaseFactory::getFactory()->getConnection();

        $query = $database->prepare("SELECT group_id FROM user_groups WHERE group_id = :group_id LIMIT 1");
        $query->execute(array(':group_id' => $groupId));

        return $query->rowCount() == 1;
    }
}
