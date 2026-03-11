import { ReservationSender } from "../models/ReservationSender.js";

export class AppController {
  constructor() {
    this.sender = new ReservationSender();
  }

  run() {
    this.sender.run();
  }
}
