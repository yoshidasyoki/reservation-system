export class ReservationSender {
  constructor() {
    this.startDay = document.getElementById('start_day');
    this.startHour = document.getElementById('start_hour');
    this.startMinute = document.getElementById('start_minute');
  }

  run() {
    console.log(this.startDay.value + this.startHour.value + this.startMinute.value);
  }
}
