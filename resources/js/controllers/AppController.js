// import { ReservationSender } from "../models/ReservationSender.js";
import { CalendarManager } from '../views/CalendarManager.js';

export class AppController {
  constructor() {
    this.calendarManager = new CalendarManager();
  }

  run() {
    this.calendarManager.run();
  }
}
