import { DashboardPage } from "@/pages/dashboard/DashboardPage";
import { createBrowserRouter } from "react-router-dom";

export const router = createBrowserRouter([
    {
    path: "/",
    element: <DashboardPage />,
  },
]);
