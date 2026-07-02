<?php 

// Creazione del ruolo "Hr Editor"
// function create_hr_editor_role() {
//     add_role(
//         'hr_editor',
//         __( 'HR Editor' ),
//         array(
//             'read' => true,
//             'edit_posts' => true,
//             'delete_posts' => true,
//             'publish_posts' => true,
//             'upload_files' => true,
//             'edit_published_posts' => true,
//             'delete_published_posts' => true,
//             'edit_others_posts' => true,
//             'delete_others_posts' => true,
//             'edit_private_posts' => true,
//             'delete_private_posts' => true,
//             'edit_others_private_posts' => true,
//             'delete_others_private_posts' => true,
//             'read_private_posts' => true,
//         )
//     );
// }
// add_action('init', 'create_hr_editor_role');

// // Aggiornamento dei permessi del ruolo "Hr Editor"
// function update_hr_editor_role() {
//     $role = get_role('hr_editor');
//     if ($role) {
//         $role->add_cap('edit_posts');
//         $role->add_cap('delete_posts');
//         $role->add_cap('publish_posts');
//         $role->add_cap('upload_files');
//         $role->add_cap('edit_published_posts');
//         $role->add_cap('delete_published_posts');
//         $role->add_cap('edit_others_posts');
//         $role->add_cap('delete_others_posts');
//         $role->add_cap('edit_private_posts');
//         $role->add_cap('delete_private_posts');
//         $role->add_cap('edit_others_private_posts');
//         $role->add_cap('delete_others_private_posts');
//         $role->add_cap('read_private_posts');
//     }
// }
// add_action('init', 'update_hr_editor_role');

// // Rimozione delle voci menu per il ruolo "HR Editor"
// function hide_menu_items_for_hr_role() {
//     if ( !current_user_can('hr_editor') ) {
//         return;
//     }
    
//     remove_menu_page('edit.php?post_type=newsroom');    // Careers Custom Post Type
//     remove_menu_page('edit.php?post_type=project');     // Project Custom Post Type
//     remove_menu_page('edit.php');                       // Posts
// }
// add_action('admin_menu', 'hide_menu_items_for_hr_role', 999);
  
