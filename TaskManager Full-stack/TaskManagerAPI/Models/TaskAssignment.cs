using System.Text.Json.Serialization;

namespace TaskManagerAPI.Models
{
    public class TaskAssignment
    {
        public int TaskId { get; set; }
        public int UerId { get; set; }
        public DateTime AssignedAt { get; set; } = DateTime.Now;


        [JsonIgnore]
        public TaskItem? Task { get; set; }

        [JsonIgnore]
        public User? User { get; set; }
    }
}
