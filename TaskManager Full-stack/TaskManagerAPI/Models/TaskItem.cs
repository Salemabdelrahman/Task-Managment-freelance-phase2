using System.Text.Json.Serialization;

namespace TaskManagerAPI.Models
{
    public class TaskItem
    {
        public string Id { get; set; }
        public string Title { get; set; }
        public string Description { get; set; }
        public string Status { get; set; } = "Pending"; // Pending, InProgress, Completed, Declined
        public string Priority { get; set; } = "Medium"; // Low, Medium, High
        public DateTime DueDate { get; set; }
        public DateTime CreatedAt { get; set; } = DateTime.UtcNow;
        public int CreatedById { get; set; }

        // Relationships
        [JsonIgnore]
        public User? CreatedBy { get; set; }

        [JsonIgnore]
        public ICollection<TaskAssignment> Assignments { get; set; } = new List<TaskAssignment>();
    }
}
