import React from "react";
import ReactDOM from "react-dom/client";
import { createBrowserRouter, RouterProvider } from "react-router-dom";

const Home = React.lazy(() => import("./pages/home/HomePage"));

const router = createBrowserRouter(
    [
        { path: "/", element: <Home /> },
        { path: "*", element: <div>Not Found</div> },
    ]
    // If deploying under a subpath, set basename: createBrowserRouter(routes, { basename: "/app" })
);

ReactDOM.createRoot(document.getElementById("root")!).render(
    <React.StrictMode>
        <React.Suspense fallback="Loading…">
            <RouterProvider router={router} />
        </React.Suspense>
    </React.StrictMode>
);
