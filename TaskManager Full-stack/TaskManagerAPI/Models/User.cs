using System.Text.Json.Serialization;

namespace TaskManagerAPI.Models
{
    public class User
    {
        public string Id { get; set; }
        public string FirstName { get; set; }
        public string LastName { get; set; }
        public string Email { get; set; }
        public string PasswordHash { get; set; } = string.Empty;
        public string Role { get; set; } = "User"; // Admin, User, Viewer
        public DateTime CreatedAt { get; set; } = DateTime.UtcNow;


        // Relationship => Task That created by user to Admin
        [JsonIgnore]
        public ICollection<TaskItem> CreatedTasks { get; set; } = new List<TaskItem>();


        // Relationship => Task that create to User 
        [JsonIgnore]
        public ICollection<TaskAssignment> AssignedTasks { get; set; } = new List<TaskAssignment>();


    }
}
